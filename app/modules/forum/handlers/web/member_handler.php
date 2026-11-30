<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_member, forum_post, forum_topic};
use MUCRM\modules\forum\support\{forum_member_service, forum_permission_service, forum_service};

class member_handler extends handler
{
    protected string $layout = 'forum.layouts.portal';

    public function show(string $account)
    {
        forum_service::ensure_seeded();

        $account = trim($account);
        if ($account === '' || !preg_match('/^[a-zA-Z0-9_\-]{1,10}$/', $account)) {
            return $this->view('forum.web.member', [
                'not_found' => true,
                'account'   => $account,
                'breadcrumbs' => [
                    ['label' => 'Fórum', 'url' => to('plugins.forum')],
                    ['label' => 'Perfil', 'url' => ''],
                ],
            ])->title('Perfil não encontrado');
        }

        $member = forum_member::query()->where('account', $account)->first();
        if (!$member) {
            // Conta pode existir no jogo sem ter postado — cria perfil leve
            try {
                $member = forum_member_service::ensure_member($account);
            } catch (\Throwable) {
                return $this->view('forum.web.member', [
                    'not_found' => true,
                    'account'   => $account,
                    'breadcrumbs' => [
                        ['label' => 'Fórum', 'url' => to('plugins.forum')],
                        ['label' => 'Perfil', 'url' => ''],
                    ],
                ])->title('Perfil não encontrado');
            }
        }

        $member->role;
        $viewer = auth_check() ? (string) auth()->memb___id : '';
        $isBanned = forum_member_service::is_banned($member);
        $canBan = $viewer !== ''
            && forum_permission_service::can_ban($viewer)
            && strcasecmp($viewer, $account) !== 0
            && !(
                $member->role
                && (int) $member->role->is_staff === 1
                && !forum_permission_service::is_staff($viewer)
            );

        $recentTopics = forum_topic::query()
            ->where('account', $account)
            ->order_by('created_at', 'DESC')
            ->limit(8)
            ->get();

        $recentPosts = forum_post::query()
            ->where('account', $account)
            ->order_by('created_at', 'DESC')
            ->limit(8)
            ->get();

        // topic_id => slug dos posts recentes, numa consulta só (link /forum/t/{slug}#p-{id})
        $postTopicSlugs = [];
        $postTopicIds = [];
        foreach ($recentPosts as $p) {
            $postTopicIds[(string) $p->topic_id] = true;
        }
        if ($postTopicIds !== []) {
            foreach (forum_topic::query()->where_in('id', array_keys($postTopicIds))->get() as $t) {
                $postTopicSlugs[strtolower((string) $t->id)] = (string) $t->slug;
            }
        }

        $display = forum_member_service::display_name($member, $account);

        return $this->view('forum.web.member', [
            'not_found'       => false,
            'member'          => $member,
            'account'         => $account,
            'display'         => $display,
            'memb_name'       => forum_member_service::memb_name_for($account),
            'main_character'  => forum_member_service::main_character_info($member),
            'is_banned'       => $isBanned,
            'can_ban'         => $canBan,
            'is_own'          => $viewer !== '' && strcasecmp($viewer, $account) === 0,
            'recent_topics'   => $recentTopics,
            'recent_posts'    => $recentPosts,
            'post_topic_slugs'=> $postTopicSlugs,
            'breadcrumbs'   => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => $display, 'url' => ''],
            ],
        ])->title('Perfil · ' . $display);
    }
}
