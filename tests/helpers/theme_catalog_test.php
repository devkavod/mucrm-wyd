<?php

namespace MUCRM\Tests\helpers;

use MUCRM\shared\services\theme_catalog;
use PHPUnit\Framework\TestCase;

/**
 * Seletor de temas: quais pastas aparecem, metadados, ordem e imagem de prévia.
 */
class theme_catalog_test extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = str_replace('\\', '/', sys_get_temp_dir()) . '/mucrm_themes_' . bin2hex(random_bytes(6));

        foreach (['default', 'muloud', 'delta', 'gates', 'mails', 'panels', 'sem-layout'] as $theme) {
            @mkdir($this->root . '/' . $theme . '/_layouts', 0777, true);

            if ($theme !== 'sem-layout') {
                file_put_contents($this->root . '/' . $theme . '/_layouts/app.mucrm.php', '<html></html>');
            }
        }

        file_put_contents($this->root . '/muloud/home.mucrm.php', 'x');
        file_put_contents($this->root . '/muloud/register.mucrm.php', 'x');
        file_put_contents($this->root . '/muloud.zip', 'zip');
        file_put_contents($this->root . '/delta/theme.json', json_encode([
            'name' => 'Delta MU', 'description' => 'Tema escuro', 'author' => 'MUCRM', 'version' => '2.1.0',
        ]));
    }

    protected function tearDown(): void
    {
        $this->remove($this->root);
    }

    private function catalog(): theme_catalog
    {
        return new theme_catalog($this->root, ['gates' => 'off', 'mails' => false, 'panels' => 'OFF', 'delta' => 'on']);
    }

    public function test_lista_so_temas_selecionaveis_com_o_ativo_primeiro(): void
    {
        $themes = $this->catalog()->all('muloud');

        // Toda pasta é tema (inclusive sem layout próprio); só as desligadas ficam de fora.
        $this->assertSame(['muloud', 'default', 'delta', 'sem-layout'], array_column($themes, 'slug'));
        $this->assertFalse($themes[3]['own_layout']);
        $this->assertTrue($themes[0]['own_layout']);
        $this->assertTrue($themes[0]['active']);
        $this->assertSame(2, $themes[0]['pages']);
        $this->assertSame('Muloud', $themes[0]['name']);
    }

    public function test_le_metadados_do_theme_json(): void
    {
        $delta = $this->catalog()->describe('delta');

        $this->assertSame('Delta MU', $delta['name']);
        $this->assertSame('Tema escuro', $delta['description']);
        $this->assertSame('MUCRM', $delta['author']);
        $this->assertSame('2.1.0', $delta['version']);
    }

    public function test_recusa_ocultos_inexistentes_e_nomes_invalidos(): void
    {
        $catalog = $this->catalog();

        foreach (['gates', 'MAILS', 'panels', 'nao-existe', '../config', 'muloud.zip', '', '.hidden'] as $slug) {
            $this->assertFalse($catalog->is_selectable($slug), $slug);
        }

        $this->assertTrue($catalog->is_selectable('delta'));
        $this->assertTrue($catalog->is_selectable('sem-layout'));
        $this->assertSame(['gates', 'mails', 'panels'], $catalog->disabled());
    }

    public function test_troca_imagem_de_previa_e_valida_o_arquivo(): void
    {
        $catalog = $this->catalog();
        $png     = tempnam(sys_get_temp_dir(), 'png');
        $image   = imagecreatetruecolor(4, 3);
        imagepng($image, $png);

        $this->assertNull($catalog->preview_file('delta'));

        @mkdir($this->root . '/delta/assets');
        file_put_contents($this->root . '/delta/assets/preview.jpg', 'antiga');

        $catalog->store_preview('delta', $png);

        $this->assertFileExists($this->root . '/delta/assets/preview.png');
        $this->assertFileDoesNotExist($this->root . '/delta/assets/preview.jpg');
        $this->assertStringEndsWith('preview.png', (string) $catalog->preview_file('delta'));

        $fake = tempnam(sys_get_temp_dir(), 'txt');
        file_put_contents($fake, '<?php echo 1;');

        try {
            $catalog->store_preview('delta', $fake);
            $this->fail('Arquivo que não é imagem deveria ser recusado.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('PNG, JPG', $e->getMessage());
        }

        try {
            $catalog->store_preview('gates', $png);
            $this->fail('Tema oculto não pode receber prévia.');
        } catch (\RuntimeException) {
            $this->assertFileDoesNotExist($this->root . '/gates/assets/preview.png');
        }

        @unlink($png);
        @unlink($fake);
    }

    private function remove(string $path): void
    {
        if (is_file($path) || is_link($path)) {
            @unlink($path);
            return;
        }

        foreach (is_dir($path) ? scandir($path) : [] as $name) {
            if ($name !== '.' && $name !== '..') {
                $this->remove($path . '/' . $name);
            }
        }

        @rmdir($path);
    }
}
