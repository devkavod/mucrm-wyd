<?php

namespace MUCRM\http\web\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\hall_fame\support\ranking_catalog;

class ranking_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index(request $req, responder $res)
    {
        $tipo = strtolower(trim((string) $req->input('tipo', '')));

        if ($tipo !== '') {
            if ($tipo === 'guild') {
                $tipo = 'guildas';
            }

            $legado = ranking_catalog::by_slug($tipo);

            if ($legado) {
                return $res->to('rankings.show', ['slug' => $legado['slug']]);
            }
        }

        $lista = ranking_catalog::items('geral_stats');
        $previews = ranking_catalog::panels('geral_stats', 5);
        $nome = (string) config('app.server.name', 'WYD');

        return $this->view('ranking.index', compact('lista', 'previews'))
            ->title('Ranking', 'Ranking de jogadores e guildas de ' . $nome . '.');
    }

    public function show(responder $res, string $slug)
    {
        $item = ranking_catalog::by_slug($slug);

        if (!$item) {
            return $res->to('rankings');
        }

        $lista = ranking_catalog::items('geral_stats');
        $estilo = ranking_catalog::style('geral_stats');
        $bloco = ranking_catalog::block($item, ranking_catalog::limit('geral_stats'));
        $nome = (string) config('app.server.name', 'WYD');

        return $this->view('ranking.table', compact('lista', 'estilo', 'bloco'))
            ->title($bloco['titulo'], 'Ranking de ' . $bloco['titulo'] . ' em ' . $nome . '.');
    }
}
