<?php

namespace MUCRM\modules\forum\handlers\admin;

use MUCRM\http\handler;
use MUCRM\modules\forum\models\forum_ban_log;
use MUCRM\modules\forum\support\{forum_member_service, forum_service};

class ban_log_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index()
    {
        forum_service::ensure_seeded();

        $logs = forum_ban_log::query()
            ->order_by('created_at', 'DESC')
            ->paginate(40);

        $accounts = [];
        foreach ($logs as $log) {
            $accounts[] = (string) $log->target_account;
            $accounts[] = (string) $log->moderator_account;
        }
        $names = forum_member_service::map_display_names($accounts);

        return $this->view('forum.admin.bans.index', [
            'logs'  => $logs,
            'names' => $names,
        ])->title('Log de banimentos');
    }
}
