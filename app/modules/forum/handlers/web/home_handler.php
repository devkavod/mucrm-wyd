<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\http\handler;
use MUCRM\modules\forum\models\forum_topic;
use MUCRM\modules\forum\support\{forum_member_service, forum_permission_service, forum_service};

class home_handler extends handler
{
    /** Layout público isolado do tema (evita ficar achatado no _layouts.app). */
    protected string $layout = 'forum.layouts.portal';

    public function index()
    {
        forum_service::ensure_seeded();

        $account = auth_check() ? (string) auth()->memb___id : null;
        $tree    = forum_service::home_tree($account);
        $stats   = forum_service::stats();

        $recent = forum_topic::query()
            ->order_by('last_post_at', 'DESC')
            ->order_by('created_at', 'DESC')
            ->limit(8)
            ->get();

        $firstCreatable = null;
        foreach ($tree as $block) {
            foreach ($block['children'] as $row) {
                $cat = $row['category'];
                if (forum_permission_service::can_create_topic($cat, $account)) {
                    $firstCreatable = $cat;
                    break 2;
                }
            }
        }

        $member = null;
        if ($account) {
            $member = forum_member_service::ensure_member($account);
        }

        $nameAccounts = [];
        foreach ($tree as $block) {
            foreach ($block['children'] as $row) {
                if (!empty($row['last_topic']['last_post_account'])) {
                    $nameAccounts[] = (string) $row['last_topic']['last_post_account'];
                }
            }
        }
        foreach ($recent as $t) {
            $nameAccounts[] = (string) ($t->last_post_account ?: $t->account);
        }
        $displayNames = forum_member_service::map_display_names($nameAccounts);

        return $this->view('forum.web.home', [
            'tree'            => $tree,
            'stats'           => $stats,
            'recent'          => $recent,
            'tags_map'        => forum_service::tags_map(),
            'first_creatable' => $firstCreatable,
            'member'          => $member,
            'account'         => $account,
            'display_names'   => $displayNames,
            'breadcrumbs'     => [
                ['label' => 'Site', 'url' => to('home')],
                ['label' => 'Fórum', 'url' => ''],
            ],
        ])->title('Fórum');
    }
}
