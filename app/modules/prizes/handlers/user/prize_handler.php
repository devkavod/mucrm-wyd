<?php

namespace MUCRM\modules\prizes\handlers\user;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\prizes\models\player_prize;
use MUCRM\modules\prizes\support\player_prize_service;

class prize_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function __invoke()
    {
        $account = auth()->memb___id;

        $pending = player_prize::with('proto')
            ->where('account', $account)
            ->where('status', player_prize::STATUS_PENDING)
            ->order_by('received_at', 'DESC')
            ->get();

        $claimed = player_prize::with('proto')
            ->where('account', $account)
            ->where('status', player_prize::STATUS_CLAIMED)
            ->order_by('claimed_at', 'DESC')
            ->limit(50)
            ->get();

        return $this->view('prizes.user.index', compact('pending', 'claimed'))
            ->title('Meus Prêmios');
    }

    public function claim(request $req, responder $res, player_prize $prize)
    {
        $account = auth();

        if ((string) $prize->account !== (string) $account->memb___id) {
            return $res->error('Prêmio inválido.')->back();
        }

        try {
            \DB::transaction(function () use ($prize, $account) {
                player_prize_service::claim($prize, $account);
            });

            return $res->success('Prêmio resgatado e enviado ao baú!')->back();
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }
}
