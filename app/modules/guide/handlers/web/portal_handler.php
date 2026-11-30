<?php

namespace MUCRM\modules\guide\handlers\web;

use MUCRM\engine\support\request;
use MUCRM\http\handler;
use MUCRM\modules\guide\models\guide_page;
use MUCRM\modules\guide\support\{guide_html, guide_service};

class portal_handler extends handler
{
    /** Layout público independente do tema/admin. */
    protected string $layout = 'guide.layouts.portal';

    public function index()
    {
        $nav = guide_service::nav_tree();
        $stats = [
            'categories' => count($nav),
            'pages'      => guide_page::query()->where('status', guide_page::STATUS_PUBLISHED)->count(),
        ];

        return $this->view('guide.web.home', [
            'nav'         => $nav,
            'stats'       => $stats,
            'activePath'  => '',
            'breadcrumbs' => [['label' => 'Guia', 'url' => to('plugins.guide')]],
            'toc'         => [],
        ])->title('Guia do Jogo');
    }

    public function search(request $req)
    {
        $q = trim((string) ($req->q ?? ''));
        $results = $q !== '' ? guide_service::search($q) : [];

        return $this->view('guide.web.search', [
            'nav'         => guide_service::nav_tree(),
            'q'           => $q,
            'results'     => $results,
            'activePath'  => '',
            'breadcrumbs' => [
                ['label' => 'Guia', 'url' => to('plugins.guide')],
                ['label' => 'Pesquisa', 'url' => to('plugins.guide.search')],
            ],
            'toc' => [],
        ])->title($q !== '' ? 'Pesquisa: ' . $q : 'Pesquisar no Guia');
    }

    public function show(request $req, ?string $seg1 = null, ?string $seg2 = null, ?string $seg3 = null, ?string $seg4 = null)
    {
        $path = implode('/', array_filter([$seg1, $seg2, $seg3, $seg4], fn ($s) => $s !== null && $s !== ''));

        $resolved = guide_service::resolve_path($path);
        if (!$resolved) {
            $redirect = guide_service::find_redirect($path);
            if ($redirect) {
                return redirect((string) guide_service::public_url($redirect));
            }

            return $this->view('guide.web.not-found', [
                'nav'         => guide_service::nav_tree(),
                'activePath'  => $path,
                'breadcrumbs' => [['label' => 'Guia', 'url' => to('plugins.guide')]],
                'toc'         => [],
            ])->title('Página não encontrada');
        }

        if ($resolved['type'] === 'category') {
            $category = $resolved['category'];
            $pages = $category->published_pages()->get();
            $children = $category->children()->get();

            return $this->view('guide.web.category', [
                'nav'         => guide_service::nav_tree(),
                'category'    => $category,
                'pages'       => $pages,
                'children'    => $children,
                'activePath'  => guide_service::category_path($category),
                'breadcrumbs' => $resolved['breadcrumbs'],
                'toc'         => [],
            ])->title($category->name . ' — Guia do Jogo');
        }

        $page = $resolved['page'];
        $prepared = guide_html::with_toc(guide_html::sanitize((string) $page->content));
        $adjacent = guide_service::adjacent_pages($page);

        return $this->view('guide.web.page', [
            'nav'         => guide_service::nav_tree(),
            'page'        => $page,
            'category'    => $resolved['category'],
            'contentHtml' => $prepared['html'],
            'toc'         => $prepared['toc'],
            'adjacent'    => $adjacent,
            'activePath'  => guide_service::page_path($page),
            'breadcrumbs' => $resolved['breadcrumbs'],
            'isPreview'   => false,
        ])->title($page->title . ' — Guia do Jogo');
    }

    /** Preview autenticado via admin (aceita rascunhos). */
    public function preview(guide_page $page)
    {
        if (!session()->has('admin_session')) {
            return redirect((string) to('admin.auth'));
        }

        $prepared = guide_html::with_toc(guide_html::sanitize((string) $page->content));
        $category = $page->category;

        return $this->view('guide.web.page', [
            'nav'         => guide_service::nav_tree(),
            'page'        => $page,
            'category'    => $category,
            'contentHtml' => $prepared['html'],
            'toc'         => $prepared['toc'],
            'adjacent'    => ['prev' => null, 'next' => null],
            'activePath'  => $category ? guide_service::page_path($page) : $page->slug,
            'breadcrumbs' => [
                ['label' => 'Guia', 'url' => to('plugins.guide')],
                ['label' => 'Preview', 'url' => '#'],
                ['label' => $page->title, 'url' => '#'],
            ],
            'isPreview' => true,
        ])->title('[Preview] ' . $page->title);
    }
}
