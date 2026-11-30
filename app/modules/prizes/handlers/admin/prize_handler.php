<?php

namespace MUCRM\modules\prizes\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\prizes\models\player_prize;

class prize_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __invoke(request $req)
    {
        $status = $req->input('status', 'pending');

        if (!in_array($status, ['pending', 'claimed', 'all'], true)) {
            $status = 'pending';
        }

        $query = player_prize::with('proto')->order_by('received_at', 'DESC');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($account = trim((string) $req->input('account', ''))) {
            $query->where('account', $account);
        }

        $prizes = $query->paginate(30);
        $accountFilter = $account;

        return $this->view('prizes.admin.index', compact('prizes', 'status', 'accountFilter'))
            ->title('Prêmios dos Jogadores');
    }
}
