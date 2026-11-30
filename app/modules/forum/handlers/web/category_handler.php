<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\forum_category;
use MUCRM\modules\forum\support\{forum_member_service, forum_permission_service, forum_service};

class category_handler extends handler
{
    protected string $layout = 'forum.layouts.portal';

    public function show(request $req, responder $res, forum_category $category)
    {
        forum_service::ensure_seeded();

        $account = auth_check() ? (string) auth()->memb___id : null;

        if (!forum_permission_service::can_view($category, $account)) {
            return $res->error('Você não tem permissão para ver esta categoria.')->to('plugins.forum');
        }

        if (!(int) $category->is_active) {
            return $res->error('Categoria indisponível.')->to('plugins.forum');
        }

        $page   = max(1, (int) ($req->input('page') ?? 1));
        $topics = forum_service::category_topics($category, $page, 20);

        $nameAccounts = [];
        foreach ($topics as $t) {
            $nameAccounts[] = (string) $t->account;
            $nameAccounts[] = (string) ($t->last_post_account ?: $t->account);
        }

        return $this->view('forum.web.category', [
            'category'      => $category,
            'topics'        => $topics,
            'tags_map'      => forum_service::tags_map(),
            'can_create'    => forum_permission_service::can_create_topic($category, $account),
            'account'       => $account,
            'display_names' => forum_member_service::map_display_names($nameAccounts),
            'breadcrumbs'   => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => $category->name, 'url' => ''],
            ],
        ])->title($category->name);
    }
}
