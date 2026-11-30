<?php

namespace MUCRM\Tests\studio;

use MUCRM\modules\studio\support\studio_exception;
use MUCRM\modules\studio\support\studio_filesystem;
use MUCRM\modules\studio\support\studio_path_guard;
use PHPUnit\Framework\TestCase;

/**
 * Criar, renomear, mover, copiar, excluir (lixeira), restaurar, upload e download.
 */
class studio_file_ops_test extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = str_replace('\\', '/', sys_get_temp_dir()) . '/mucrm_studio_ops_' . bin2hex(random_bytes(6));

        foreach ([
            'config/app.php',
            'config/system.php',
            'routes/web.php',
            'app/modules/slider/views/home.mucrm.php',
            'themes/default/home.mucrm.php',
            'themes/default/assets/app.css',
            'themes/default/assets/img/logo.png',
            'themes/muloud/home.mucrm.php',
            'themes/muloud/.htaccess',
        ] as $file) {
            $path = $this->root . '/' . $file;
            @mkdir(dirname($path), 0777, true);
            file_put_contents($path, '<?php // ' . $file);
        }
    }

    protected function tearDown(): void
    {
        foreach (['', '_backups', '_trash'] as $suffix) {
            $this->remove($this->root . $suffix);
        }
    }

    private function fs(): studio_filesystem
    {
        return new studio_filesystem(new studio_path_guard($this->root), $this->root . '_backups', $this->root . '_trash', 'muloud');
    }

    private function denied(callable $operation, ?int $status = null): void
    {
        try {
            $operation();
            $this->fail('A operação deveria ter sido recusada.');
        } catch (studio_exception $e) {
            if ($status !== null) {
                $this->assertSame($status, $e->getCode(), $e->getMessage());
            }
        }
    }

    public function test_cria_arquivo_e_pasta(): void
    {
        $fs = $this->fs();

        $file = $fs->create_file('themes/default/novo.css', 'body{}');
        $this->assertSame(['path' => 'themes/default/novo.css', 'name' => 'novo.css', 'type' => 'file'], array_intersect_key($file, array_flip(['path', 'name', 'type'])));
        $this->assertSame('body{}', file_get_contents($this->root . '/themes/default/novo.css'));
        $this->assertSame(hash('sha256', 'body{}'), $file['hash']);

        $dir = $fs->create_dir('themes/default/partials');
        $this->assertSame('dir', $dir['type']);
        $this->assertDirectoryExists($this->root . '/themes/default/partials');

        $fs->create_file('themes/default/partials/a/b.css', '');
        $this->assertFileExists($this->root . '/themes/default/partials/a/b.css');
        $fs->create_dir('themes/default/x/y');
        $this->assertDirectoryExists($this->root . '/themes/default/x/y');

        $this->denied(fn () => $fs->create_file('themes/default/novo.css'), 409);
        $this->denied(fn () => $fs->create_dir('themes/default/partials'), 409);
        $this->denied(fn () => $fs->create_file('themes/default/x.php', '<?php if ('), 422);
        $this->denied(fn () => $fs->create_file('themes/default/x.phtml'), 422);
        $this->denied(fn () => $fs->create_file('themes/default/.htaccess'), 422);
        $this->denied(fn () => $fs->create_file('themes/default/dump.sql'), 422);
        $this->denied(fn () => $fs->create_file('vendor/pacote/a.css'), 422);
        $this->assertDirectoryDoesNotExist($this->root . '/vendor/pacote');
        $this->denied(fn () => $fs->create_file('vendor/a.php'));
        $this->denied(fn () => $fs->create_file('raiz.txt'));
        $this->assertFileDoesNotExist($this->root . '/themes/default/x.php');
    }

    public function test_renomeia_e_move(): void
    {
        $fs = $this->fs();

        $renamed = $fs->rename('themes/default/assets/app.css', 'themes/default/assets/main.css');
        $this->assertSame('themes/default/assets/main.css', $renamed['path']);
        $this->assertSame('themes/default/assets/app.css', $renamed['from']);
        $this->assertFileExists($this->root . '/themes/default/assets/main.css');
        $this->assertFileDoesNotExist($this->root . '/themes/default/assets/app.css');

        $fs->rename('themes/default/assets', 'themes/default/static');
        $this->assertFileExists($this->root . '/themes/default/static/img/logo.png');

        // Mover entre pastas.
        $fs->rename('themes/default/static/main.css', 'app/modules/slider/views/main.css');
        $this->assertFileExists($this->root . '/app/modules/slider/views/main.css');

        $this->denied(fn () => $fs->rename('themes/default/static', 'themes/default/static/img/static'), 422);
        $this->denied(fn () => $fs->rename('themes/default/home.mucrm.php', 'themes/muloud/home.mucrm.php'), 409);
        $this->denied(fn () => $fs->rename('themes/default/home.mucrm.php', 'themes/default/home.phtml'), 422);
        $this->denied(fn () => $fs->rename('themes/default/home.mucrm.php', 'config/system.php'));
        $this->denied(fn () => $fs->rename('config/system.php', 'config/sys.php'), 403);
        $this->denied(fn () => $fs->rename('themes/muloud', 'themes/muloud2'), 422);
        $this->denied(fn () => $fs->rename('config', 'configs'), 422);
        $this->denied(fn () => $fs->rename('routes', 'themes/default/routes'), 422);
    }

    public function test_renomeia_so_maiusculas(): void
    {
        $fs = $this->fs();

        $fs->rename('themes/default/home.mucrm.php', 'themes/default/Home.mucrm.php');
        $this->assertContains('Home.mucrm.php', scandir($this->root . '/themes/default'));
    }

    public function test_copia_e_duplica(): void
    {
        $fs = $this->fs();

        $copy = $fs->duplicate('themes/default/home.mucrm.php');
        $this->assertSame('themes/default/home (cópia).mucrm.php', $copy['path']);
        $this->assertSame('themes/default/home (cópia 2).mucrm.php', $fs->duplicate('themes/default/home.mucrm.php')['path']);

        $dir = $fs->duplicate('themes/default/assets');
        $this->assertSame('themes/default/assets (cópia)', $dir['path']);
        $this->assertFileExists($this->root . '/themes/default/assets (cópia)/img/logo.png');

        $fs->copy('themes/default', 'themes/novo');
        $this->assertFileExists($this->root . '/themes/novo/assets/app.css');

        $this->denied(fn () => $fs->copy('themes/default', 'themes/default/sub'), 422);
        $this->denied(fn () => $fs->copy('themes/default/home.mucrm.php', 'themes/muloud/home.mucrm.php'), 409);
    }

    public function test_exclui_para_a_lixeira_e_restaura(): void
    {
        $fs = $this->fs();

        $deleted = $fs->delete('themes/default/assets');
        $this->assertDirectoryDoesNotExist($this->root . '/themes/default/assets');
        $this->assertNotEmpty($deleted['trash_id']);

        $fs->delete('themes/default/home.mucrm.php');

        $items = $fs->trash();
        $this->assertCount(2, $items);
        $this->assertEqualsCanonicalizing(['themes/default/assets', 'themes/default/home.mucrm.php'], array_column($items, 'path'));

        $restored = $fs->restore($deleted['trash_id']);
        $this->assertSame('dir', $restored['type']);
        $this->assertFileExists($this->root . '/themes/default/assets/img/logo.png');
        $this->assertCount(1, $fs->trash());

        // O caminho original foi ocupado: não sobrescreve.
        file_put_contents($this->root . '/themes/default/home.mucrm.php', 'novo');
        $id = $fs->trash()[0]['id'];
        $this->denied(fn () => $fs->restore($id), 409);
        $this->assertSame('novo', file_get_contents($this->root . '/themes/default/home.mucrm.php'));

        $this->denied(fn () => $fs->restore('../../etc'), 404);
        $this->denied(fn () => $fs->delete('themes/muloud'), 422);
        $this->denied(fn () => $fs->delete('config'), 422);
        $this->denied(fn () => $fs->delete('themes'), 422);
        $this->denied(fn () => $fs->delete('config/system.php'), 403);
        $this->denied(fn () => $fs->delete('themes/muloud/.htaccess'), 403);
        $this->assertFileExists($this->root . '/themes/muloud/.htaccess');

        // Pode excluir arquivos dentro do tema ativo.
        $fs->delete('themes/muloud/home.mucrm.php');
        $this->assertFileDoesNotExist($this->root . '/themes/muloud/home.mucrm.php');
    }

    public function test_upload_cria_pastas_e_substitui_com_backup(): void
    {
        $fs  = $this->fs();
        $tmp = tempnam(sys_get_temp_dir(), 'up');
        file_put_contents($tmp, "\x89PNG\r\n\x1a\n binário");

        $result = $fs->import('themes/default/assets/novas/pasta/logo2.png', $tmp);
        $this->assertFalse($result['replaced']);
        $this->assertSame(filesize($tmp), filesize($this->root . '/themes/default/assets/novas/pasta/logo2.png'));

        $this->denied(fn () => $fs->import('themes/default/assets/img/logo.png', $tmp), 409);

        $replaced = $fs->import('themes/default/assets/img/logo.png', $tmp, true);
        $this->assertTrue($replaced['replaced']);
        $this->assertCount(1, glob($this->root . '_backups/*/*.bak'));

        file_put_contents($tmp, '<?php if (');
        $this->denied(fn () => $fs->import('themes/default/quebrado.php', $tmp), 422);
        $this->denied(fn () => $fs->import('themes/default/shell.phtml', $tmp), 422);
        $this->denied(fn () => $fs->import('themes/default/.user.ini', $tmp), 422);
        $this->denied(fn () => $fs->import('public/x.png', $tmp));
        $this->assertFileDoesNotExist($this->root . '/themes/default/quebrado.php');

        @unlink($tmp);
    }

    public function test_raw_serve_binario_com_tipo(): void
    {
        $file = $this->fs()->raw('themes/default/assets/img/logo.png');

        $this->assertSame('image/png', $file['mime']);
        $this->assertTrue($file['inline']);
        $this->assertSame('<?php // themes/default/assets/img/logo.png', stream_get_contents($file['handle']));
        fclose($file['handle']);

        $this->assertFalse($this->fs()->raw('themes/default/home.mucrm.php')['inline']);
        $this->denied(fn () => $this->fs()->raw('config/system.php'), 403);
        $this->denied(fn () => $this->fs()->raw('themes/muloud/.htaccess'), 403);
    }

    private function remove(string $path): void
    {
        if (is_link($path) || is_file($path)) {
            @unlink($path);
            return;
        }

        if (!is_dir($path)) {
            return;
        }

        foreach (scandir($path) as $name) {
            if ($name !== '.' && $name !== '..') {
                $this->remove($path . '/' . $name);
            }
        }

        @rmdir($path);
    }
}
