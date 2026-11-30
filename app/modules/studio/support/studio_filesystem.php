<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\support;

/**
 * Única classe do Studio que acessa o disco a partir de caminhos do cliente.
 * Todo caminho passa por studio_path_guard e studio_policy antes de qualquer operação.
 */
final class studio_filesystem
{
    private const MAX_ENTRIES = 2000;

    private const MAX_READ_BYTES = 2 * 1024 * 1024;

    private const MAX_UPLOAD_BYTES = 20 * 1024 * 1024;

    private const MAX_RAW_BYTES = 50 * 1024 * 1024;

    private const MAX_COPY_ENTRIES = 2000;

    private const MAX_COPY_BYTES = 200 * 1024 * 1024;

    private const MAX_TRASH_LIST = 100;

    private const TRASH_DAYS = 30;

    /** Tipos servidos por raw() para pré-visualização; o resto vai como download. */
    private const MIME = [
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
        'webp' => 'image/webp', 'avif' => 'image/avif', 'bmp' => 'image/bmp', 'ico' => 'image/x-icon',
        'svg' => 'image/svg+xml', 'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf',
        'otf' => 'font/otf', 'mp3' => 'audio/mpeg', 'ogg' => 'audio/ogg', 'wav' => 'audio/wav',
        'mp4' => 'video/mp4', 'webm' => 'video/webm', 'pdf' => 'application/pdf',
    ];

    private ?string $activeThemeName;

    /**
     * @param string|null $backupDir Pasta dos backups (padrão: storage/app/studio/backups). Informada apenas em testes.
     * @param string|null $trashDir Pasta da lixeira (padrão: storage/app/studio/trash). Informada apenas em testes.
     * @param string|null $activeTheme Tema ativo, protegido contra exclusão (padrão: config('system.theme')).
     */
    public function __construct(
        private readonly studio_path_guard $guard = new studio_path_guard(),
        private readonly ?string $backupDir = null,
        private readonly ?string $trashDir = null,
        ?string $activeTheme = null
    ) {
        $this->activeThemeName = $activeTheme;
    }

    /** Limite de upload por arquivo: o menor entre o do editor e o da hospedagem. */
    public static function upload_limit(): int
    {
        $limit = self::MAX_UPLOAD_BYTES;

        foreach (['upload_max_filesize', 'post_max_size'] as $key) {
            $bytes = self::ini_bytes((string) ini_get($key));

            if ($bytes > 0) {
                $limit = min($limit, $bytes);
            }
        }

        return $limit;
    }

    /**
     * Lista um diretório. Só devolve o que a política permite acessar; itens bloqueados
     * e links simbólicos não aparecem.
     *
     * @return array{path: string, entries: list<array{name: string, path: string, type: string}>, truncated: bool}
     */
    public function list(string $input): array
    {
        $relative = $this->guard->normalize($input);

        // Política antes de tocar o disco: não revela se o caminho bloqueado existe.
        if (!studio_policy::allows($relative, true)) {
            throw studio_exception::denied();
        }

        $directory = $this->guard->resolve_existing($relative);
        $names     = is_dir($directory) ? @scandir($directory) : false;

        if ($names === false) {
            throw studio_exception::denied();
        }

        $entries   = [];
        $truncated = false;

        foreach ($names as $name) {
            if ($name === '.' || $name === '..') {
                continue;
            }

            // Nomes que o guard não aceitaria não são endereçáveis: ficam ocultos.
            if (!mb_check_encoding($name, 'UTF-8') || !studio_path_guard::is_valid_segment($name)) {
                continue;
            }

            $full = $directory . '/' . $name;

            // Links (inclusive junctions do Windows) não são acessíveis, então nem aparecem.
            if (is_link($full) || !$this->guard->is_direct($full)) {
                continue;
            }

            $isDir = is_dir($full);
            $path  = $relative === '' ? $name : $relative . '/' . $name;

            if (!studio_policy::allows($path, $isDir)) {
                continue;
            }

            if (count($entries) >= self::MAX_ENTRIES) {
                $truncated = true;
                break;
            }

            $entries[] = [
                'name' => $name,
                'path' => $path,
                'type' => $isDir ? 'dir' : 'file',
            ];
        }

        usort($entries, static function (array $a, array $b): int {
            $aDir = $a['type'] === 'dir';
            $bDir = $b['type'] === 'dir';

            return $aDir === $bDir ? strnatcasecmp($a['name'], $b['name']) : ($aDir ? -1 : 1);
        });

        return [
            'path'      => $relative,
            'entries'   => $entries,
            'truncated' => $truncated,
        ];
    }

    /**
     * Lê um arquivo de texto (UTF-8) para o editor.
     *
     * O hash devolvido será exigido pelo salvamento (bloqueio otimista: se o arquivo
     * mudou no disco desde a leitura, o salvamento é recusado).
     *
     * @return array{path: string, name: string, content: string, size: int, modified: int, hash: string}
     */
    public function read(string $input): array
    {
        $relative = $this->guard->normalize($input);

        if ($relative === '' || !studio_policy::allows($relative, false)) {
            throw studio_exception::denied();
        }

        $file = $this->guard->resolve_existing($relative);

        if (!is_file($file)) {
            throw studio_exception::denied();
        }

        if (!is_readable($file)) {
            throw studio_exception::unreadable();
        }

        $size = @filesize($file);

        if ($size === false || $size > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        // Lê no máximo o limite + 1 byte: o arquivo pode ter crescido após o filesize().
        $content = @file_get_contents($file, false, null, 0, self::MAX_READ_BYTES + 1);

        if ($content === false) {
            throw studio_exception::unreadable();
        }

        if (strlen($content) > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        if (str_contains($content, "\0") || !mb_check_encoding($content, 'UTF-8')) {
            throw studio_exception::not_text();
        }

        return [
            'path'     => $relative,
            'name'     => basename($relative),
            'content'  => $content,
            'size'     => strlen($content),
            'modified' => (int) @filemtime($file),
            'hash'     => hash('sha256', $content),
        ];
    }

    /**
     * Salva um arquivo existente, somente com funções nativas do PHP.
     *
     * Fluxo: caminho e política → conteúdo (UTF-8, tamanho, sintaxe PHP) → bloqueio
     * otimista pelo hash lido → permissão da hospedagem → backup da versão anterior →
     * gravação (arquivo temporário + rename quando a pasta permite) → opcache.
     *
     * @return array{path: string, size: int, modified: int, hash: string}
     */
    public function write(string $input, string $content, string $baseHash): array
    {
        $relative = $this->guard->normalize($input);

        if ($relative === '' || !studio_policy::allows($relative, false)) {
            throw studio_exception::denied();
        }

        $file = $this->guard->resolve_existing($relative);

        if (!is_file($file)) {
            throw studio_exception::denied();
        }

        if (strlen($content) > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        if (str_contains($content, "\0") || !mb_check_encoding($content, 'UTF-8')) {
            throw studio_exception::not_text();
        }

        // Erro de sintaxe num .php (rotas, views, handlers) derrubaria o site.
        if (str_ends_with(strtolower($relative), '.php')) {
            try {
                token_get_all($content, TOKEN_PARSE);
            } catch (\ParseError $e) {
                throw studio_exception::syntax($e->getMessage(), $e->getLine());
            }
        }

        clearstatcache(true, $file);
        $current = @file_get_contents($file);

        if ($current === false) {
            throw studio_exception::unreadable();
        }

        if (!hash_equals(hash('sha256', $current), $baseHash)) {
            throw studio_exception::conflict();
        }

        if (!is_writable($file)) {
            throw studio_exception::not_writable();
        }

        $this->backup($relative, $current);
        $this->replace($file, $content);

        if (function_exists('opcache_invalidate') && str_ends_with(strtolower($relative), '.php')) {
            @opcache_invalidate($file, true);
        }

        clearstatcache(true, $file);

        return [
            'path'     => $relative,
            'size'     => strlen($content),
            'modified' => (int) @filemtime($file),
            'hash'     => hash('sha256', $content),
        ];
    }

    /**
     * Cria um arquivo novo (falha se já existir). Mesmas regras de conteúdo do salvamento.
     *
     * @return array{path: string, name: string, type: string, size: int, hash: string}
     */
    public function create_file(string $input, string $content = ''): array
    {
        $relative = $this->guard->normalize($input);

        $this->assert_content($relative, $content);

        if (!studio_policy::allows_new($relative, false)) {
            throw studio_exception::invalid_name();
        }

        // "partials/header.mucrm.php" cria a pasta que faltar (como no VS Code).
        $this->ensure_dir(self::parent_of($relative));

        $target = $this->new_target($relative, false);

        if (@file_put_contents($target, $content, LOCK_EX) !== strlen($content)) {
            @unlink($target);
            throw studio_exception::not_writable();
        }

        return $this->entry($relative, false) + ['size' => strlen($content), 'hash' => hash('sha256', $content)];
    }

    /**
     * Cria uma pasta nova (falha se já existir).
     *
     * @return array{path: string, name: string, type: string}
     */
    public function create_dir(string $input): array
    {
        $relative = $this->guard->normalize($input);

        if (!studio_policy::allows_new($relative, true)) {
            throw studio_exception::invalid_name();
        }

        $this->ensure_dir(self::parent_of($relative));

        $target = $this->new_target($relative, true);

        if (!@mkdir($target, 0755) && !is_dir($target)) {
            throw studio_exception::not_writable();
        }

        return $this->entry($relative, true);
    }

    /**
     * Renomeia ou move um arquivo/pasta. O destino não pode existir; pastas estruturais
     * (raízes de zona, tema ativo) não podem ser movidas.
     *
     * @return array{path: string, name: string, type: string, from: string}
     */
    public function rename(string $from, string $to): array
    {
        $source = $this->guard->normalize($from);
        $target = $this->guard->normalize($to);

        [$file, $isDir] = $this->existing_item($source);

        if ($this->is_protected($source)) {
            throw studio_exception::protected_path();
        }

        if ($source === $target) {
            return $this->entry($target, $isDir) + ['from' => $source];
        }

        if ($isDir && self::inside(mb_strtolower($target, 'UTF-8'), mb_strtolower($source, 'UTF-8'))) {
            throw studio_exception::into_itself();
        }

        // Windows: "Home.php" → "home.php" é o mesmo arquivo; troca em duas etapas.
        if (PHP_OS_FAMILY === 'Windows' && strcasecmp($source, $target) === 0) {
            if (!studio_policy::allows_new($target, $isDir)) {
                throw studio_exception::invalid_name();
            }

            $destination = dirname($file) . '/' . basename($target);
            $temp        = dirname($file) . '/.studio-' . bin2hex(random_bytes(6)) . '.tmp';

            if (!@rename($file, $temp)) {
                throw studio_exception::not_writable();
            }

            if (!@rename($temp, $destination)) {
                @rename($temp, $file);
                throw studio_exception::not_writable();
            }
        } else {
            $destination = $this->new_target($target, $isDir);

            if (!@rename($file, $destination)) {
                throw studio_exception::not_writable();
            }
        }

        $this->forget_code($file, $isDir);

        return $this->entry($target, $isDir) + ['from' => $source];
    }

    /**
     * Copia um arquivo ou uma pasta (sem seguir links) para um destino novo.
     *
     * @return array{path: string, name: string, type: string, from: string}
     */
    public function copy(string $from, string $to): array
    {
        $source = $this->guard->normalize($from);
        $target = $this->guard->normalize($to);

        [$file, $isDir] = $this->existing_item($source);

        if ($isDir && self::inside(mb_strtolower($target, 'UTF-8'), mb_strtolower($source, 'UTF-8'))) {
            throw studio_exception::into_itself();
        }

        $destination = $this->new_target($target, $isDir);

        if ($isDir) {
            $count = 0;
            $bytes = 0;
            $this->measure_tree($file, $count, $bytes);

            if ($count > self::MAX_COPY_ENTRIES || $bytes > self::MAX_COPY_BYTES) {
                throw studio_exception::too_many(self::MAX_COPY_ENTRIES);
            }

            if (!$this->copy_tree($file, $destination)) {
                $this->remove_tree($destination);
                throw studio_exception::not_writable();
            }
        } elseif (!@copy($file, $destination)) {
            @unlink($destination);
            throw studio_exception::not_writable();
        }

        return $this->entry($target, $isDir) + ['from' => $source];
    }

    /**
     * Copia para o mesmo diretório com um nome livre: "home (cópia).mucrm.php".
     *
     * @return array{path: string, name: string, type: string, from: string}
     */
    public function duplicate(string $input): array
    {
        $source = $this->guard->normalize($input);

        [$file, $isDir] = $this->existing_item($source);

        $name   = basename($source);
        $parent = self::parent_of($source);
        $dot    = $isDir ? false : strpos($name, '.', 1);
        $stem   = $dot === false ? $name : substr($name, 0, $dot);
        $ext    = $dot === false ? '' : substr($name, $dot);

        for ($i = 1; $i <= 50; $i++) {
            $candidate = $stem . ($i === 1 ? ' (cópia)' : " (cópia {$i})") . $ext;

            clearstatcache(true, dirname($file) . '/' . $candidate);

            if (!file_exists(dirname($file) . '/' . $candidate)) {
                return $this->copy($source, $parent === '' ? $candidate : $parent . '/' . $candidate);
            }
        }

        throw studio_exception::exists($stem . ' (cópia)' . $ext);
    }

    /**
     * Move o arquivo/pasta para a lixeira do Studio (storage/app/studio/trash), de onde
     * pode ser restaurado por 30 dias.
     *
     * @return array{path: string, name: string, type: string, trash_id: string}
     */
    public function delete(string $input): array
    {
        $relative = $this->guard->normalize($input);

        [$file, $isDir] = $this->existing_item($relative);

        if ($this->is_protected($relative)) {
            throw studio_exception::protected_path();
        }

        $root = $this->trash_root();
        $id   = date('Ymd-His') . '-' . bin2hex(random_bytes(4));
        $slot = $root . '/' . $id;

        if (!@mkdir($slot, 0755, true) && !is_dir($slot)) {
            throw studio_exception::not_writable();
        }

        $meta = [
            'path'       => $relative,
            'name'       => basename($relative),
            'type'       => $isDir ? 'dir' : 'file',
            'size'       => $isDir ? null : (int) @filesize($file),
            'deleted_at' => time(),
        ];

        if (@file_put_contents($slot . '/meta.json', json_encode($meta, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) === false) {
            @rmdir($slot);
            throw studio_exception::not_writable();
        }

        if (!@rename($file, $slot . '/item')) {
            // Pasta com arquivo em uso (comum no Windows): copia e remove.
            $copied = $isDir ? $this->copy_tree($file, $slot . '/item') : @copy($file, $slot . '/item');

            if (!$copied || !$this->remove_tree($file)) {
                $this->remove_tree($slot);
                throw studio_exception::not_writable();
            }
        }

        $this->forget_code($file, $isDir);
        $this->purge_trash($root);

        return $this->entry($relative, $isDir) + ['trash_id' => $id];
    }

    /**
     * Itens da lixeira, do mais recente para o mais antigo.
     *
     * @return list<array{id: string, path: string, name: string, type: string, size: int|null, deleted_at: int}>
     */
    public function trash(): array
    {
        $root  = $this->trash_root(false);
        $items = [];

        foreach (is_dir($root) ? (@scandir($root, SCANDIR_SORT_DESCENDING) ?: []) : [] as $id) {
            if (!self::is_trash_id($id)) {
                continue;
            }

            $meta = json_decode((string) @file_get_contents($root . '/' . $id . '/meta.json'), true);

            if (!is_array($meta) || !is_string($meta['path'] ?? null) || !file_exists($root . '/' . $id . '/item')) {
                continue;
            }

            $items[] = [
                'id'         => $id,
                'path'       => $meta['path'],
                'name'       => (string) ($meta['name'] ?? basename($meta['path'])),
                'type'       => ($meta['type'] ?? '') === 'dir' ? 'dir' : 'file',
                'size'       => isset($meta['size']) ? (int) $meta['size'] : null,
                'deleted_at' => (int) ($meta['deleted_at'] ?? 0),
            ];

            if (count($items) >= self::MAX_TRASH_LIST) {
                break;
            }
        }

        return $items;
    }

    /**
     * Devolve um item da lixeira ao caminho original (que não pode estar ocupado).
     *
     * @return array{path: string, name: string, type: string}
     */
    public function restore(string $id): array
    {
        if (!self::is_trash_id($id)) {
            throw studio_exception::trash_missing();
        }

        $slot = $this->trash_root(false) . '/' . $id;
        $meta = json_decode((string) @file_get_contents($slot . '/meta.json'), true);

        if (!is_array($meta) || !is_string($meta['path'] ?? null) || !file_exists($slot . '/item')) {
            throw studio_exception::trash_missing();
        }

        $relative = $this->guard->normalize($meta['path']);
        $isDir    = is_dir($slot . '/item');

        $this->ensure_dir(self::parent_of($relative));

        $target = $this->new_target($relative, $isDir);

        if (!@rename($slot . '/item', $target)) {
            throw studio_exception::not_writable();
        }

        $this->remove_tree($slot);

        return $this->entry($relative, $isDir);
    }

    /**
     * Grava um arquivo enviado (upload). Cria as pastas que faltarem (envio de pasta).
     * Com $overwrite, substitui um arquivo existente guardando backup da versão anterior.
     *
     * @param string $source Arquivo temporário já validado pelo handler (is_uploaded_file).
     * @return array{path: string, name: string, type: string, size: int, replaced: bool}
     */
    public function import(string $input, string $source, bool $overwrite = false): array
    {
        $relative = $this->guard->normalize($input);
        $size     = is_file($source) ? (int) @filesize($source) : -1;

        if ($size < 0) {
            throw studio_exception::upload_failed();
        }

        if ($size > self::upload_limit()) {
            throw studio_exception::too_large(self::upload_limit());
        }

        if (!studio_policy::allows_new($relative, false)) {
            throw studio_exception::invalid_name();
        }

        if (str_ends_with(strtolower($relative), '.php')) {
            $this->assert_content($relative, (string) @file_get_contents($source));
        }

        $this->ensure_dir(self::parent_of($relative));

        $parent   = $this->guard->resolve_existing(self::parent_of($relative));
        $target   = $parent . '/' . basename($relative);
        $replaced = false;

        clearstatcache(true, $target);

        if (file_exists($target) || is_link($target)) {
            if (!$overwrite) {
                throw studio_exception::exists(basename($relative));
            }

            $target = $this->guard->resolve_existing($relative);

            if (!is_file($target)) {
                throw studio_exception::exists(basename($relative));
            }

            if (!is_writable($target)) {
                throw studio_exception::not_writable();
            }

            $this->backup_file($relative, $target);
            $replaced = true;
        }

        $temp = $parent . '/.studio-' . bin2hex(random_bytes(6)) . '.tmp';

        if (!@copy($source, $temp) || !@rename($temp, $target)) {
            @unlink($temp);
            throw studio_exception::not_writable();
        }

        $this->forget_code($target, false);

        return $this->entry($relative, false) + ['size' => $size, 'replaced' => $replaced];
    }

    /**
     * Abre um arquivo para download ou pré-visualização (imagens, fontes, áudio…).
     *
     * @return array{handle: resource, name: string, size: int, mime: string, inline: bool}
     */
    public function raw(string $input): array
    {
        $relative = $this->guard->normalize($input);

        if ($relative === '' || !studio_policy::allows($relative, false)) {
            throw studio_exception::denied();
        }

        $file = $this->guard->resolve_existing($relative);

        if (!is_file($file)) {
            throw studio_exception::denied();
        }

        $size = @filesize($file);

        if ($size === false || $size > self::MAX_RAW_BYTES) {
            throw studio_exception::too_large(self::MAX_RAW_BYTES);
        }

        $handle = @fopen($file, 'rb');

        if ($handle === false) {
            throw studio_exception::unreadable();
        }

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        return [
            'handle' => $handle,
            'name'   => basename($relative),
            'size'   => (int) $size,
            'mime'   => self::MIME[$ext] ?? 'application/octet-stream',
            'inline' => isset(self::MIME[$ext]),
        ];
    }

    /* ------------------------------------------------------------ auxiliares */

    /** @return array{path: string, name: string, type: string} */
    private function entry(string $relative, bool $isDir): array
    {
        return ['path' => $relative, 'name' => basename($relative), 'type' => $isDir ? 'dir' : 'file'];
    }

    /**
     * Resolve um item existente que a política permite acessar.
     *
     * @return array{0: string, 1: bool} caminho absoluto e se é pasta
     */
    private function existing_item(string $relative): array
    {
        if ($relative === '') {
            throw studio_exception::denied();
        }

        $expected = $this->guard->root() . '/' . $relative;
        $isDir    = is_dir($expected) && !is_link($expected);

        if (!studio_policy::allows($relative, $isDir)) {
            throw studio_exception::denied();
        }

        $file = $this->guard->resolve_existing($relative);

        if ($isDir ? !is_dir($file) : !is_file($file)) {
            throw studio_exception::denied();
        }

        return [$file, $isDir];
    }

    /**
     * Valida um caminho que ainda não existe: nome permitido, pasta pai existente e
     * acessível e nenhum item com o mesmo nome.
     */
    private function new_target(string $relative, bool $isDir): string
    {
        if (!studio_policy::allows_new($relative, $isDir)) {
            throw studio_exception::invalid_name();
        }

        $parentPath = self::parent_of($relative);

        if (!studio_policy::allows($parentPath, true)) {
            throw studio_exception::denied();
        }

        $parent = $this->guard->resolve_existing($parentPath);

        if (!is_dir($parent)) {
            throw studio_exception::denied();
        }

        $target = $parent . '/' . basename($relative);

        clearstatcache(true, $target);

        if (file_exists($target) || is_link($target)) {
            throw studio_exception::exists(basename($relative));
        }

        return $target;
    }

    /** Cria as pastas que faltam até $relative, validando cada uma. */
    private function ensure_dir(string $relative): void
    {
        $current = '';

        foreach ($relative === '' ? [] : explode('/', $relative) as $segment) {
            $current = $current === '' ? $segment : $current . '/' . $segment;
            $path    = $this->guard->root() . '/' . $current;

            clearstatcache(true, $path);

            if (file_exists($path) || is_link($path)) {
                if (!studio_policy::allows($current, true) || !is_dir($this->guard->resolve_existing($current))) {
                    throw studio_exception::denied();
                }

                continue;
            }

            $target = $this->new_target($current, true);

            if (!@mkdir($target, 0755) && !is_dir($target)) {
                throw studio_exception::not_writable();
            }
        }
    }

    private function assert_content(string $relative, string $content): void
    {
        if (strlen($content) > self::MAX_READ_BYTES) {
            throw studio_exception::too_large(self::MAX_READ_BYTES);
        }

        if (str_contains($content, "\0") || !mb_check_encoding($content, 'UTF-8')) {
            throw studio_exception::not_text();
        }

        if (str_ends_with(strtolower($relative), '.php')) {
            try {
                token_get_all($content, TOKEN_PARSE);
            } catch (\ParseError $e) {
                throw studio_exception::syntax($e->getMessage(), $e->getLine());
            }
        }
    }

    private function is_protected(string $relative): bool
    {
        if ($this->activeThemeName === null) {
            try {
                $this->activeThemeName = function_exists('config') ? (string) config('system.theme_live', config('system.theme', '')) : '';
            } catch (\Throwable) {
                $this->activeThemeName = '';
            }
        }

        return studio_policy::is_protected($relative, $this->activeThemeName);
    }

    /** Remove do opcache o PHP que deixou de existir no caminho antigo. */
    private function forget_code(string $file, bool $isDir): void
    {
        if (!$isDir && function_exists('opcache_invalidate') && str_ends_with(strtolower($file), '.php')) {
            @opcache_invalidate($file, true);
        }
    }

    private function trash_root(bool $create = true): string
    {
        $root = rtrim(str_replace('\\', '/', $this->trashDir ?? storage_path('app/studio/trash')), '/');

        if ($create && !is_dir($root) && !@mkdir($root, 0755, true) && !is_dir($root)) {
            throw studio_exception::not_writable();
        }

        return $root;
    }

    /** Apaga de vez o que está na lixeira há mais de 30 dias. */
    private function purge_trash(string $root): void
    {
        $limit = date('Ymd-His', time() - self::TRASH_DAYS * 86400);

        foreach (@scandir($root) ?: [] as $id) {
            if (self::is_trash_id($id) && strcmp($id, $limit) < 0) {
                $this->remove_tree($root . '/' . $id);
            }
        }
    }

    private static function is_trash_id(string $id): bool
    {
        return (bool) preg_match('/^\d{8}-\d{6}-[0-9a-f]{8}$/', $id);
    }

    private static function parent_of(string $relative): string
    {
        $slash = strrpos($relative, '/');

        return $slash === false ? '' : substr($relative, 0, $slash);
    }

    private static function inside(string $path, string $dir): bool
    {
        return $path === $dir || str_starts_with($path, $dir . '/');
    }

    private function measure_tree(string $dir, int &$count, int &$bytes): void
    {
        foreach (@scandir($dir) ?: [] as $name) {
            if ($name === '.' || $name === '..') {
                continue;
            }

            $path = $dir . '/' . $name;

            if (++$count > self::MAX_COPY_ENTRIES || is_link($path)) {
                continue;
            }

            if (is_dir($path)) {
                $this->measure_tree($path, $count, $bytes);
            } else {
                $bytes += (int) @filesize($path);
            }
        }
    }

    /** Copia uma pasta recursivamente, ignorando links. */
    private function copy_tree(string $from, string $to): bool
    {
        if (!@mkdir($to, 0755) && !is_dir($to)) {
            return false;
        }

        foreach (@scandir($from) ?: [] as $name) {
            if ($name === '.' || $name === '..' || is_link($from . '/' . $name)) {
                continue;
            }

            $ok = is_dir($from . '/' . $name)
                ? $this->copy_tree($from . '/' . $name, $to . '/' . $name)
                : @copy($from . '/' . $name, $to . '/' . $name);

            if (!$ok) {
                return false;
            }
        }

        return true;
    }

    /** Remove arquivo ou pasta recursivamente, sem seguir links. */
    private function remove_tree(string $path): bool
    {
        if (is_link($path)) {
            return @unlink($path) || @rmdir($path);
        }

        if (is_file($path)) {
            return @unlink($path);
        }

        if (!is_dir($path)) {
            return true;
        }

        foreach (@scandir($path) ?: [] as $name) {
            if ($name !== '.' && $name !== '..' && !$this->remove_tree($path . '/' . $name)) {
                return false;
            }
        }

        return @rmdir($path);
    }

    /** Backup de um arquivo (inclusive binário) antes de ser substituído por upload. */
    private function backup_file(string $relative, string $file): void
    {
        $dir  = rtrim($this->backupDir ?? storage_path('app/studio/backups'), '/') . '/' . date('Y-m-d');
        $name = str_replace('/', '__', $relative) . '.' . date('His') . '-' . bin2hex(random_bytes(4)) . '.bak';

        if ((!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) || !@copy($file, $dir . '/' . $name)) {
            throw studio_exception::backup_failed();
        }
    }

    private static function ini_bytes(string $value): int
    {
        if (!preg_match('/^\s*(\d+)\s*([kmg]?)/i', $value, $m)) {
            return 0;
        }

        return (int) $m[1] * match (strtolower($m[2])) {
            'g'     => 1024 ** 3,
            'm'     => 1024 ** 2,
            'k'     => 1024,
            default => 1,
        };
    }

    /** Guarda a versão anterior em storage/app/studio/backups/AAAA-MM-DD/. */
    private function backup(string $relative, string $content): void
    {
        $dir  = rtrim($this->backupDir ?? storage_path('app/studio/backups'), '/') . '/' . date('Y-m-d');
        $name = str_replace('/', '__', $relative) . '.' . date('His') . '-' . substr(hash('sha256', $content), 0, 8) . '.bak';

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw studio_exception::backup_failed();
        }

        if (@file_put_contents($dir . '/' . $name, $content, LOCK_EX) !== strlen($content)) {
            throw studio_exception::backup_failed();
        }
    }

    /**
     * Substitui o conteúdo do arquivo. Se a pasta permitir, grava num temporário ao lado
     * e troca com rename (o arquivo nunca fica pela metade); senão, grava direto com LOCK_EX.
     */
    private function replace(string $file, string $content): void
    {
        $dir = dirname($file);

        if (is_writable($dir)) {
            $temp = $dir . '/.studio-' . bin2hex(random_bytes(6)) . '.tmp';
            $perms = @fileperms($file);

            if (@file_put_contents($temp, $content, LOCK_EX) === strlen($content)) {
                if ($perms !== false) {
                    @chmod($temp, $perms & 0777);
                }

                if (@rename($temp, $file)) {
                    return;
                }
            }

            @unlink($temp);
        }

        if (@file_put_contents($file, $content, LOCK_EX) !== strlen($content)) {
            throw studio_exception::not_writable();
        }
    }
}
