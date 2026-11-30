<?php

namespace MUCRM\modules\streamer\handlers\user;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\streamer\models\{streamer, streamer_withdrawal};
use MUCRM\modules\streamer\support\streamer_service;

class streamer_panel_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function __invoke(request $req, responder $res)
    {
        $account = auth();

        if (!(int) ($account->streamer_active ?? 0)) {
            return $res->error('Você não possui acesso ao painel de streamer.')->to('user.panel');
        }

        $streamer = streamer::query()->where('account', $account->memb___id)->first();
        if (!$streamer) {
            $streamer = streamer_service::ensure_profile($account);
        }

        $donations = donation::query()
            ->where('streamer_id', $streamer->id)
            ->where('status', 'approved')
            ->order_by('created_at', 'DESC')
            ->paginate(15);

        $approvedAll = donation::query()
            ->where('streamer_id', $streamer->id)
            ->where('status', 'approved')
            ->get();

        $withdrawals = streamer_withdrawal::query()
            ->where('streamer_id', $streamer->id)
            ->order_by('created_at', 'DESC')
            ->limit(30)
            ->get();

        return $this->view('Streamer.user.panel', [
            'streamer'        => $streamer,
            'percentage'      => (float) ($account->streamer_percentage ?? 0),
            'donations'       => $donations,
            'donationsCount'  => $approvedAll->count(),
            'donationsTotal'  => (float) $approvedAll->sum('price'),
            'commissionTotal' => (float) $approvedAll->sum('streamer_commission'),
            'withdrawals'     => $withdrawals,
        ])->title('Painel Streamer');
    }
}
