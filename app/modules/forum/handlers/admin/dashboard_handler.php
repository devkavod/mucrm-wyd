<?php

namespace MUCRM\modules\forum\handlers\admin;

use MUCRM\http\handler;
use MUCRM\modules\forum\models\forum_topic;
use MUCRM\modules\forum\support\forum_service;

class dashboard_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __invoke()
    {
        forum_service::ensure_seeded();

        $recent = forum_topic::query()
            ->order_by('last_post_at', 'DESC')
            ->order_by('created_at', 'DESC')
            ->limit(12)
            ->get();

        return $this->view('forum.admin.dashboard', [
            'stats'  => forum_service::stats(),
            'recent' => $recent,
        ])->title('Fórum');
    }
}
