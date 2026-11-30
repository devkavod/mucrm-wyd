<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\shared\services;

use MUCRM\engine\support\url_manager;
use MUCRM\engine\template\theme_preview;

/**
 * Temas do site disponíveis para o seletor do painel.
 *
 * Toda pasta em themes/ é um tema, nativamente: criou themes/new, ele aparece.
 * Para uma pasta não ser tratada como tema (gates, mails, panels ou uma pasta
 * sua), desligue em config/system.php:
 *
 *   'themes' => ['gates' => 'off', 'mails' => 'off', 'minha-pasta' => 'off'],
 *
 * Tema sem _layouts/app.mucrm.php funciona usando as views do default como base.
 *
 * Metadados opcionais em themes/{tema}/theme.json:
 *   { "name": "MuLoud", "description": "...", "author": "...", "version": "1.0.0" }
 *
 * Imagem de prévia: themes/{tema}/assets/preview.(webp|png|jpg|jpeg|gif).
 */
final class theme_catalog
{
    public const PREVIEW_EXTENSIONS = ['webp', 'png', 'jpg', 'jpeg', 'gif'];

    public const PREVIEW_MAX_BYTES = 4 * 1024 * 1024;

    private string $root;

    /** @var list<string> */
    private array $disabled;

    /**
     * @param string|null $root Pasta themes/ (padrão: base_path('themes')). Informada apenas em testes.
     * @param array<string, mixed>|null $themes Mapa pasta => 'off' (padrão: config('system.themes')).
     */
    public function __construct(?string $root = null, ?array $themes = null)
    {
        $this->root     = rtrim(str_replace('\\', '/', $root ?? base_path('themes')), '/');
        $this->disabled = theme_preview::disabled($themes);
    }

    /**
     * Pastas de themes/ desligadas que existem, para mostrar no rodapé do seletor.
     *
     * @return list<string>
     */
    public function disabled(): array
    {
        $found = [];

        foreach (@scandir($this->root) ?: [] as $slug) {
            if (in_array(strtolower($slug), $this->disabled, true) && is_dir($this->root . '/' . $slug)) {
                $found[] = $slug;
            }
        }

        return $found;
    }

    /**
     * Todos os temas selecionáveis, o ativo primeiro e o resto em ordem alfabética.
     *
     * @return list<array{slug: string, name: string, description: string, author: string, version: string, preview: string|null, active: bool, pages: int, updated: int}>
     */
    public function all(?string $active = null): array
    {
        $active ??= (string) config('system.theme_live', config('system.theme', ''));
        $themes = [];

        foreach (@scandir($this->root) ?: [] as $slug) {
            if ($this->is_selectable($slug)) {
                $themes[] = $this->describe($slug, strcasecmp($slug, $active) === 0);
            }
        }

        usort($themes, static fn (array $a, array $b) => ($b['active'] <=> $a['active']) ?: strnatcasecmp($a['name'], $b['name']));

        return $themes;
    }

    /** Pasta de themes/ que conta como tema (existe e não está desligada). */
    public function is_selectable(string $slug): bool
    {
        if (!theme_preview::valid_name($slug) || in_array(strtolower($slug), $this->disabled, true)) {
            return false;
        }

        $dir = $this->root . '/' . $slug;

        return is_dir($dir) && !is_link($dir);
    }

    /**
     * @return array{slug: string, name: string, description: string, author: string, version: string, preview: string|null, active: bool, pages: int, updated: int}
     */
    public function describe(string $slug, bool $active = false): array
    {
        $dir  = $this->root . '/' . $slug;
        $meta = is_file($dir . '/theme.json') ? json_decode((string) @file_get_contents($dir . '/theme.json'), true) : null;
        $meta = is_array($meta) ? $meta : [];

        $text = static fn (string $key, string $default = '') => is_string($meta[$key] ?? null) && trim($meta[$key]) !== ''
            ? mb_substr(trim($meta[$key]), 0, 300)
            : $default;

        $pages = 0;

        foreach (@scandir($dir) ?: [] as $file) {
            if (str_ends_with($file, '.mucrm.php')) {
                $pages++;
            }
        }

        return [
            'slug'        => $slug,
            'name'        => $text('name', ucwords(str_replace(['-', '_'], ' ', $slug))),
            'description' => $text('description'),
            'author'      => $text('author'),
            'version'     => $text('version'),
            'preview'     => $this->preview_url($slug),
            'active'      => $active,
            'pages'       => $pages,
            'own_layout'  => is_file($dir . '/_layouts/app.mucrm.php'),
            'updated'     => (int) @filemtime($dir),
        ];
    }

    /** Caminho absoluto da prévia atual do tema, se houver. */
    public function preview_file(string $slug): ?string
    {
        foreach (self::PREVIEW_EXTENSIONS as $ext) {
            $file = $this->root . '/' . $slug . '/assets/preview.' . $ext;

            if (is_file($file)) {
                return $file;
            }
        }

        return null;
    }

    public function preview_url(string $slug): ?string
    {
        $file = $this->preview_file($slug);

        if ($file === null) {
            return null;
        }

        return rtrim(url_manager::get_base_url(), '/') . '/themes/' . rawurlencode($slug) . '/assets/' . basename($file)
            . '?v=' . (int) @filemtime($file);
    }

    /**
     * Troca a imagem de prévia do tema. Valida que o arquivo é mesmo uma imagem
     * (getimagesize) e grava como assets/preview.{ext}, removendo a anterior.
     *
     * @throws \RuntimeException mensagem pronta para o usuário
     */
    public function store_preview(string $slug, string $source): string
    {
        if (!$this->is_selectable($slug)) {
            throw new \RuntimeException('Tema não encontrado.');
        }

        $size = is_file($source) ? (int) @filesize($source) : 0;

        if ($size <= 0 || $size > self::PREVIEW_MAX_BYTES) {
            throw new \RuntimeException('A imagem precisa ter até 4 MB.');
        }

        $info = @getimagesize($source);
        $ext  = match ($info[2] ?? null) {
            IMAGETYPE_WEBP => 'webp',
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_GIF  => 'gif',
            default        => null,
        };

        if ($ext === null) {
            throw new \RuntimeException('Envie uma imagem PNG, JPG, WebP ou GIF.');
        }

        $dir = $this->root . '/' . $slug . '/assets';

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Não foi possível criar a pasta assets do tema.');
        }

        $target = $dir . '/preview.' . $ext;
        $temp   = $dir . '/.preview-' . bin2hex(random_bytes(6)) . '.tmp';

        if (!@copy($source, $temp) || !@rename($temp, $target)) {
            @unlink($temp);
            throw new \RuntimeException('O PHP não tem permissão para gravar na pasta do tema.');
        }

        foreach (self::PREVIEW_EXTENSIONS as $other) {
            if ($other !== $ext) {
                @unlink($dir . '/preview.' . $other);
            }
        }

        return $target;
    }
}
