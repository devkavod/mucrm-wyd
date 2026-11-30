<?php

namespace MUCRM\Tests\studio;

use MUCRM\modules\studio\support\studio_exception;
use MUCRM\modules\studio\support\studio_filesystem;
use MUCRM\modules\studio\support\studio_path_guard;
use MUCRM\modules\studio\support\studio_policy;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Guard, política, listagem e leitura do explorador do Studio.
 * Usa uma cópia mínima da estrutura do MUCRM em um diretório temporário.
 */
class studio_filesystem_test extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = str_replace('\\', '/', sys_get_temp_dir()) . '/mucrm_studio_' . bin2hex(random_bytes(6));

        foreach ([
            'index.php',
            '.env',
            'composer.json',
            'config/app.php',
            'config/system.php',
            'config/webshop/skills.php',
            'database/migrations/2024_01_01_000001_create_users_table.php',
            'bootstrap/app.php',
            'bootstrap/helpers.php',
            'bootstrap/scheduler.php',
            'app/autoload.php',
            'app/engine/core/kernel.php',
            'app/http/middlewares/admin_auth.php',
            'app/shared/services/platform_cache.php',
            'app/modules/slider/routes.php',
            'app/modules/slider/views/home.mucrm.php',
            'app/modules/slider/frontend/node_modules/pkg/index.js',
            'app/modules/studio/routes.php',
            'routes/web.php',
            'storage/logs/mucrm.log',
            'themes/default/home.mucrm.php',
            'themes/default/assets/app.css',
            'themes/default/.htaccess',
            'themes/default/error_log',
            'themes/default/dump.sql',
            'vendor/autoload.php',
        ] as $file) {
            $path = $this->root . '/' . $file;
            @mkdir(dirname($path), 0777, true);
            file_put_contents($path, '<?php // fixture');
        }
    }

    protected function tearDown(): void
    {
        @chmod($this->root . '/themes/default/home.mucrm.php', 0666);
        $this->remove($this->root);
        $this->remove($this->root . '_backups');
    }

    private function filesystem(): studio_filesystem
    {
        return new studio_filesystem(new studio_path_guard($this->root), $this->root . '_backups');
    }

    /** @return list<string> arquivos de backup criados */
    private function backups(): array
    {
        return glob($this->root . '_backups/*/*.bak') ?: [];
    }

    /** @return array<string, string> nome => tipo */
    private function names(string $path): array
    {
        return array_column($this->filesystem()->list($path)['entries'], 'type', 'name');
    }

    // ---------------------------------------------------------------- normalize

    /** @return array<string, array{string}> */
    public static function rejected_paths(): array
    {
        return [
            'traversal'              => ['../config/system.php'],
            'traversal no meio'      => ['themes/../config/system.php'],
            'traversal com barra \\' => ['themes\\..\\config\\system.php'],
            'absoluto unix'          => ['/etc/passwd'],
            'absoluto windows'       => ['C:/Windows/win.ini'],
            'unidade relativa'       => ['c:config'],
            'unc'                    => ['//server/share/x'],
            'wrapper php'            => ['php://filter/resource=config/system.php'],
            'wrapper phar'           => ['phar://x.phar/a'],
            'home'                   => ['~/x'],
            'byte nulo'              => ["themes/a\0.php"],
            'controle'               => ["themes/a\n.php"],
            'utf8 inválido'          => ["themes/\xff.php"],
            'ads ntfs'               => ['config/system.php::$DATA'],
            'ads em zona'            => ['themes/default/home.mucrm.php::$DATA'],
            'ponto final'            => ['config/system.php.'],
            'espaço final'           => ['config/system.php '],
            'dispositivo'            => ['themes/CON'],
            'dispositivo com ext'    => ['themes/default/nul.txt'],
            'nome curto 8.3'         => ['CONFIG~1/system.php'],
            'segmento longo'         => ['themes/' . str_repeat('a', 256)],
            'caminho longo'          => [str_repeat('a/', 600)],
        ];
    }

    #[DataProvider('rejected_paths')]
    public function test_normalize_rejects(string $input): void
    {
        $this->expectException(studio_exception::class);
        (new studio_path_guard($this->root))->normalize($input);
    }

    public function test_normalize_accepts_and_cleans(): void
    {
        $guard = new studio_path_guard($this->root);

        $this->assertSame('', $guard->normalize(''));
        $this->assertSame('', $guard->normalize('./'));
        $this->assertSame('themes/default/home.mucrm.php', $guard->normalize('themes//default/./home.mucrm.php'));
        $this->assertSame('themes/default', $guard->normalize('themes\\default\\'));
    }

    // ---------------------------------------------------------------- política

    /** @return array<string, array{string, bool, bool}> */
    public static function policy_cases(): array
    {
        return [
            // permitidos
            'raiz'                 => ['', true, true],
            'app (navegação)'      => ['app', true, true],
            'app/modules'          => ['app/modules', true, true],
            'bootstrap (navegação)'=> ['bootstrap', true, true],
            'bootstrap/helpers'    => ['bootstrap/helpers.php', false, true],
            'themes'               => ['themes', true, true],
            'tema'                 => ['themes/default', true, true],
            'view do tema'         => ['themes/default/home.mucrm.php', false, true],
            'painel admin'         => ['themes/panels/admin', true, true],
            'routes'               => ['routes/web.php', false, true],
            'módulo'               => ['app/modules/slider', true, true],
            'http'                 => ['app/http/middlewares/admin_auth.php', false, true],
            'shared'               => ['app/shared/services', true, true],
            'config'               => ['config', true, true],
            'config/app.php'       => ['config/app.php', false, true],
            'config/webshop'       => ['config/webshop/skills.php', false, true],
            'database'             => ['database/migrations', true, true],
            'pasta com extensão'   => ['themes/default/libs.zip', true, true],
            // bloqueados
            'config/system.php'    => ['config/system.php', false, false],
            'SYSTEM maiúsculo'     => ['CONFIG/SYSTEM.PHP', false, false],
            'studio'               => ['app/modules/studio', true, false],
            'dentro do studio'     => ['app/modules/studio/routes.php', false, false],
            'STUDIO maiúsculo'     => ['APP/MODULES/STUDIO', true, false],
            'bootstrap/app.php'    => ['bootstrap/app.php', false, false],
            'bootstrap/scheduler'  => ['bootstrap/scheduler.php', false, false],
            'engine'               => ['app/engine', true, false],
            'autoload'             => ['app/autoload.php', false, false],
            'index.php'            => ['index.php', false, false],
            'composer.json'        => ['composer.json', false, false],
            'vendor'               => ['vendor', true, false],
            'storage'              => ['storage', true, false],
            'install'              => ['install', true, false],
            'public'               => ['public', true, false],
            'tests'                => ['tests', true, false],
            '.env'                 => ['.env', false, false],
            '.git'                 => ['.git', true, false],
            '.env em config'       => ['config/.env', false, false],
            '.htaccess em tema'    => ['themes/default/.htaccess', false, false],
            '.user.ini'            => ['themes/default/.user.ini', false, false],
            'error_log cPanel'     => ['themes/default/error_log', false, false],
            'php.ini'              => ['config/php.ini', false, false],
            'web.config'           => ['themes/default/web.config', false, false],
            'node_modules'         => ['app/modules/slider/frontend/node_modules', true, false],
            'dump sql'             => ['database/dump.sql', false, false],
            'chave privada'        => ['config/server.KEY', false, false],
        ];
    }

    #[DataProvider('policy_cases')]
    public function test_policy(string $path, bool $isDir, bool $expected): void
    {
        $this->assertSame($expected, studio_policy::allows($path, $isDir));
    }

    // ---------------------------------------------------------------- listagem

    public function test_root_lists_only_accessible_items(): void
    {
        $this->assertSame(
            ['app', 'bootstrap', 'config', 'database', 'routes', 'themes'],
            array_keys($this->names(''))
        );
    }

    public function test_listing_hides_blocked_items(): void
    {
        $this->assertSame(['http', 'modules', 'shared'], array_keys($this->names('app')));
        $this->assertSame(['helpers.php'], array_keys($this->names('bootstrap')));
        $this->assertSame(['webshop', 'app.php'], array_keys($this->names('config')));
        $this->assertSame(['slider'], array_keys($this->names('app/modules')));
        $this->assertSame(['assets', 'home.mucrm.php'], array_keys($this->names('themes/default')));
        $this->assertArrayNotHasKey('node_modules', $this->names('app/modules/slider/frontend'));
    }

    public function test_directories_come_first(): void
    {
        $this->assertSame(['webshop' => 'dir', 'app.php' => 'file'], $this->names('config'));
    }

    /** @return array<string, array{string}> */
    public static function denied_listings(): array
    {
        return [
            'engine'          => ['app/engine'],
            'studio'          => ['app/modules/studio'],
            'vendor'          => ['vendor'],
            'storage'         => ['storage'],
            'node_modules'    => ['app/modules/slider/frontend/node_modules'],
            'traversal'       => ['themes/../vendor'],
            'inexistente'     => ['themes/nao-existe'],
            'arquivo'         => ['themes/default/home.mucrm.php'],
        ];
    }

    #[DataProvider('denied_listings')]
    public function test_listing_denied(string $path): void
    {
        $this->expectException(studio_exception::class);
        $this->filesystem()->list($path);
    }

    public function test_denied_message_is_generic(): void
    {
        $messages = [];

        foreach (['vendor', 'themes/nao-existe', '../x'] as $path) {
            try {
                $this->filesystem()->list($path);
            } catch (studio_exception $e) {
                $messages[] = $e->getMessage();
            }
        }

        $this->assertCount(3, $messages);
        $this->assertCount(1, array_unique($messages));
    }

    // ---------------------------------------------------------------- leitura

    public function test_read_returns_content_and_hash(): void
    {
        file_put_contents($this->root . '/themes/default/home.mucrm.php', "<?php echo 'olá';\n");

        $file = $this->filesystem()->read('themes/default/home.mucrm.php');

        $this->assertSame('themes/default/home.mucrm.php', $file['path']);
        $this->assertSame('home.mucrm.php', $file['name']);
        $this->assertSame("<?php echo 'olá';\n", $file['content']);
        $this->assertSame(strlen($file['content']), $file['size']);
        $this->assertSame(hash('sha256', $file['content']), $file['hash']);
    }

    /** @return array<string, array{string}> */
    public static function allowed_reads(): array
    {
        return [
            'módulo'            => ['app/modules/slider/routes.php'],
            'rota'              => ['routes/web.php'],
            'config/app.php'    => ['config/app.php'],
            'config/webshop'    => ['config/webshop/skills.php'],
            'migration'         => ['database/migrations/2024_01_01_000001_create_users_table.php'],
            'bootstrap/helpers' => ['bootstrap/helpers.php'],
            'middleware'        => ['app/http/middlewares/admin_auth.php'],
            'shared'            => ['app/shared/services/platform_cache.php'],
        ];
    }

    #[DataProvider('allowed_reads')]
    public function test_read_allowed(string $path): void
    {
        $this->assertSame($path, $this->filesystem()->read($path)['path']);
    }

    /** @return array<string, array{string}> */
    public static function denied_reads(): array
    {
        return [
            'config/system.php'   => ['config/system.php'],
            'SYSTEM maiúsculo'    => ['CONFIG/SYSTEM.PHP'],
            'ads'                 => ['config/system.php::$DATA'],
            'traversal'           => ['themes/../config/system.php'],
            '.env'                => ['.env'],
            'index.php'           => ['index.php'],
            'composer.json'       => ['composer.json'],
            'autoload'            => ['app/autoload.php'],
            'engine'              => ['app/engine/core/kernel.php'],
            'bootstrap/app.php'   => ['bootstrap/app.php'],
            'studio'              => ['app/modules/studio/routes.php'],
            'vendor'              => ['vendor/autoload.php'],
            'storage'             => ['storage/logs/mucrm.log'],
            '.htaccess'           => ['themes/default/.htaccess'],
            'error_log'           => ['themes/default/error_log'],
            'dump sql'            => ['themes/default/dump.sql'],
            'node_modules'        => ['app/modules/slider/frontend/node_modules/pkg/index.js'],
            'diretório'           => ['themes/default'],
            'raiz'                => [''],
            'inexistente'         => ['themes/default/nao-existe.php'],
        ];
    }

    #[DataProvider('denied_reads')]
    public function test_read_denied(string $path): void
    {
        try {
            $this->filesystem()->read($path);
            $this->fail("Leitura deveria ser negada: {$path}");
        } catch (studio_exception $e) {
            $this->assertSame(403, $e->getCode());
            $this->assertSame('Caminho não permitido.', $e->getMessage());
        }
    }

    public function test_read_rejects_binary_and_non_utf8(): void
    {
        file_put_contents($this->root . '/themes/default/assets/logo.png', "\x89PNG\r\n\x1a\n\0\0\0");
        file_put_contents($this->root . '/themes/default/latin1.php', "<?php echo '\xE9';");

        foreach (['themes/default/assets/logo.png', 'themes/default/latin1.php'] as $path) {
            try {
                $this->filesystem()->read($path);
                $this->fail("Deveria recusar: {$path}");
            } catch (studio_exception $e) {
                $this->assertSame(422, $e->getCode());
            }
        }
    }

    public function test_read_rejects_large_file(): void
    {
        file_put_contents($this->root . '/themes/default/assets/big.css', str_repeat('a', 2 * 1024 * 1024 + 1));

        $this->expectExceptionCode(422);
        $this->filesystem()->read('themes/default/assets/big.css');
    }

    // ---------------------------------------------------------------- gravação

    public function test_write_saves_content_and_keeps_backup(): void
    {
        $path = 'themes/default/home.mucrm.php';
        $file = $this->filesystem()->read($path);
        $new  = "<div><?= 'novo' ?></div>\n";

        $result = $this->filesystem()->write($path, $new, $file['hash']);

        $this->assertSame($new, file_get_contents($this->root . '/' . $path));
        $this->assertSame(hash('sha256', $new), $result['hash']);
        $this->assertSame(strlen($new), $result['size']);

        $backups = $this->backups();
        $this->assertCount(1, $backups);
        $this->assertSame($file['content'], file_get_contents($backups[0]));
        $this->assertStringContainsString('themes__default__home.mucrm.php', basename($backups[0]));

        // Nenhum temporário sobra na pasta.
        $this->assertSame([], glob($this->root . '/themes/default/.studio-*') ?: []);
    }

    public function test_write_chain_uses_new_hash(): void
    {
        $path   = 'routes/web.php';
        $first  = $this->filesystem()->write($path, "<?php\n// 1\n", $this->filesystem()->read($path)['hash']);
        $second = $this->filesystem()->write($path, "<?php\n// 2\n", $first['hash']);

        $this->assertSame("<?php\n// 2\n", file_get_contents($this->root . '/' . $path));
        $this->assertNotSame($first['hash'], $second['hash']);
    }

    public function test_write_rejects_stale_hash(): void
    {
        $path = 'routes/web.php';
        $file = $this->filesystem()->read($path);

        // Outra pessoa alterou o arquivo depois da leitura.
        file_put_contents($this->root . '/' . $path, "<?php // outra alteração\n");

        try {
            $this->filesystem()->write($path, "<?php // minha\n", $file['hash']);
            $this->fail('Deveria recusar por conflito.');
        } catch (studio_exception $e) {
            $this->assertSame(409, $e->getCode());
        }

        $this->assertSame("<?php // outra alteração\n", file_get_contents($this->root . '/' . $path));
        $this->assertSame([], $this->backups());
    }

    public function test_write_rejects_php_syntax_error(): void
    {
        $path = 'app/modules/slider/routes.php';
        $file = $this->filesystem()->read($path);

        try {
            $this->filesystem()->write($path, "<?php\nuri::get('/x', [a::class, 'b']\n", $file['hash']);
            $this->fail('Deveria recusar por erro de sintaxe.');
        } catch (studio_exception $e) {
            $this->assertSame(422, $e->getCode());
            $this->assertStringContainsString('linha', $e->getMessage());
        }

        $this->assertSame($file['content'], file_get_contents($this->root . '/' . $path));
    }

    public function test_write_accepts_template_with_html(): void
    {
        $path    = 'themes/default/home.mucrm.php';
        $content = "<?php if (\$a): ?>\n<p><?= e(\$b) ?></p>\n<?php endif; ?>\n";

        $this->filesystem()->write($path, $content, $this->filesystem()->read($path)['hash']);

        $this->assertSame($content, file_get_contents($this->root . '/' . $path));
    }

    public function test_write_rejects_binary_content(): void
    {
        $path = 'themes/default/assets/app.css';

        $this->expectExceptionCode(422);
        $this->filesystem()->write($path, "body{}\0", $this->filesystem()->read($path)['hash']);
    }

    /** @return array<string, array{string}> */
    public static function denied_writes(): array
    {
        return [
            'config/system.php' => ['config/system.php'],
            'SYSTEM maiúsculo'  => ['CONFIG/SYSTEM.PHP'],
            'ads'               => ['config/system.php::$DATA'],
            'traversal'         => ['themes/../config/system.php'],
            '.env'              => ['.env'],
            'index.php'         => ['index.php'],
            'engine'            => ['app/engine/core/kernel.php'],
            'studio'            => ['app/modules/studio/routes.php'],
            '.htaccess'         => ['themes/default/.htaccess'],
            'inexistente'       => ['themes/default/novo.php'],
            'diretório'         => ['themes/default'],
        ];
    }

    #[DataProvider('denied_writes')]
    public function test_write_denied(string $path): void
    {
        $before = @file_get_contents($this->root . '/config/system.php');

        try {
            $this->filesystem()->write($path, '<?php // invasão', hash('sha256', (string) $before));
            $this->fail("Gravação deveria ser negada: {$path}");
        } catch (studio_exception $e) {
            $this->assertSame(403, $e->getCode());
        }

        $this->assertSame($before, @file_get_contents($this->root . '/config/system.php'));
        $this->assertSame([], $this->backups());
    }

    public function test_write_reports_read_only_file(): void
    {
        $path = 'themes/default/home.mucrm.php';
        $file = $this->filesystem()->read($path);

        chmod($this->root . '/' . $path, 0444);
        clearstatcache();

        if (is_writable($this->root . '/' . $path)) {
            $this->markTestSkipped('O sistema não respeita a permissão somente leitura para este usuário.');
        }

        try {
            $this->filesystem()->write($path, '<p>x</p>', $file['hash']);
            $this->fail('Deveria recusar arquivo somente leitura.');
        } catch (studio_exception $e) {
            $this->assertSame(422, $e->getCode());
            $this->assertStringContainsString('permissão', $e->getMessage());
        }
    }

    // ---------------------------------------------------------------- links

    public function test_symlink_to_protected_file_is_hidden_and_denied(): void
    {
        $link = $this->root . '/config/leak.php';

        if (!@symlink($this->root . '/config/system.php', $link)) {
            $this->markTestSkipped('Sistema não permite criar links simbólicos (Windows sem privilégio).');
        }

        $this->assertArrayNotHasKey('leak.php', $this->names('config'));

        $this->expectException(studio_exception::class);
        $this->filesystem()->read('config/leak.php');
    }

    public function test_symlinked_parent_directory_is_denied(): void
    {
        $link = $this->root . '/themes/escape';

        if (!@symlink($this->root . '/app', $link)) {
            $this->markTestSkipped('Sistema não permite criar links simbólicos (Windows sem privilégio).');
        }

        // "themes/escape/engine" está em zona permitida pelo nome, mas aponta para app/engine.
        $this->expectException(studio_exception::class);
        $this->filesystem()->list('themes/escape/engine');
    }

    public function test_windows_junction_is_denied(): void
    {
        if (PHP_OS_FAMILY !== 'Windows' || !function_exists('exec')) {
            $this->markTestSkipped('Junctions existem apenas no Windows.');
        }

        $link   = str_replace('/', '\\', $this->root . '/themes/junction');
        $target = str_replace('/', '\\', $this->root . '/vendor');
        exec('cmd /c mklink /J "' . $link . '" "' . $target . '" 2>NUL', $output, $code);

        if ($code !== 0 || !is_dir($link)) {
            $this->markTestSkipped('Não foi possível criar a junction.');
        }

        $this->assertArrayNotHasKey('junction', $this->names('themes'));

        $this->expectException(studio_exception::class);
        $this->filesystem()->list('themes/junction');
    }

    public function test_hard_link_is_denied(): void
    {
        $link = $this->root . '/config/copia.php';

        if (!@link($this->root . '/config/system.php', $link)) {
            $this->markTestSkipped('Sistema não permite criar hard links.');
        }

        $this->expectException(studio_exception::class);
        $this->filesystem()->read('config/copia.php');
    }

    // ---------------------------------------------------------------- utilitários

    private function remove(string $path): void
    {
        if (is_link($path) || (PHP_OS_FAMILY === 'Windows' && is_dir($path) && $this->is_junction($path))) {
            // Remove o link sem seguir o destino.
            @rmdir($path) || @unlink($path);

            return;
        }

        if (is_dir($path)) {
            foreach (scandir($path) ?: [] as $item) {
                if ($item !== '.' && $item !== '..') {
                    $this->remove($path . '/' . $item);
                }
            }

            @rmdir($path);

            return;
        }

        // Arquivo comum ou link pendente (junction cujo destino já foi removido).
        if (!@unlink($path)) {
            @rmdir($path);
        }
    }

    private function is_junction(string $path): bool
    {
        $real   = realpath($path);
        $parent = realpath(dirname($path));

        if ($real === false || $parent === false) {
            return false;
        }

        $expected = str_replace('\\', '/', $parent) . '/' . basename($path);

        return strcasecmp(str_replace('\\', '/', $real), $expected) !== 0;
    }
}
