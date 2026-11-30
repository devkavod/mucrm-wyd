<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\foundation\autoload_runtime;
use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, session};
use MUCRM\engine\template\theme_preview;
use MUCRM\http\handler;
use MUCRM\shared\services\theme_catalog;

/**
 * Seletor de temas do site: lista os temas de themes/ (menos os ocultos em
 * system.themes como 'off'), ativa um tema e troca a imagem de prévia.
 */
class theme_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        $catalog = new theme_catalog();

        return $this->view('panels.admin.configs.themes', [
            'themes' => $catalog->all(),
            'hidden' => $catalog->disabled(),
        ])->title('Temas do Site');
    }

    public function activate(request $req, responder $res)
    {
        $slug    = (string) ($req->all()['theme'] ?? '');
        $catalog = new theme_catalog();

        if (!$catalog->is_selectable($slug)) {
            return $res->error('Tema inválido ou indisponível.')->back('admin.config.themes');
        }

        if (strcasecmp($slug, (string) config('system.theme_live', config('system.theme'))) === 0) {
            return $res->warning('Este tema já está ativo.')->back('admin.config.themes');
        }

        try {
            config_write::set('system.theme', $slug);
        } catch (\Throwable) {
            return $res->error('Não foi possível gravar config/system.php. Verifique a permissão de escrita.')->back('admin.config.themes');
        }

        // Quem estava em prévia passa a ver o tema ativo normalmente.
        session::forget(theme_preview::SESSION_KEY);

        // O cache de produção guarda a configuração compilada: precisa acompanhar a troca.
        if (config('system.environment') === 'production') {
            autoload_runtime::compile_cache();
        } else {
            autoload_runtime::clear_production_cache();
        }

        $name = $catalog->describe($slug)['name'];

        return $res->success("Tema \"{$name}\" ativado. O site já está usando o novo visual.")->back('admin.config.themes');
    }

    public function preview(request $req, responder $res, $theme)
    {
        $file = $_FILES['preview'] ?? null;

        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string) ($file['tmp_name'] ?? ''))) {
            return $res->error('Escolha uma imagem de até 4 MB.')->back('admin.config.themes');
        }

        try {
            (new theme_catalog())->store_preview((string) $theme, $file['tmp_name']);
        } catch (\RuntimeException $e) {
            return $res->error($e->getMessage())->back('admin.config.themes');
        }

        return $res->success('Imagem de prévia atualizada.')->back('admin.config.themes');
    }
}
