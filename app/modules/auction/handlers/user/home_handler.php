<?php

namespace MUCRM\modules\auction\handlers\user;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\auction\models\auction;
use MUCRM\modules\auction\models\auction_bid;
use MUCRM\modules\auction\support\auction_bid_service;
use MUCRM\shared\services\coins\coin_wallet_service;

class home_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function __construct()
    {
        if (!config('app.plugins.auction.active')) {
            res()->error('Plugin desativado')->back('home');
        }
    }

    public function __invoke()
    {
        $auctions = auction::query()
            ->where('status', auction::STATUS_ACTIVE)
            ->order_by('ends_at', 'ASC')
            ->paginate(12);

        return $this->view('auction.user.index', compact('auctions'))
            ->title('Leilões');
    }

    public function show(request $req, responder $res, auction $auction)
    {
        if ($auction->status === auction::STATUS_DRAFT) {
            return $res->error('Leilão não disponível.')->to('plugins.auction');
        }

        $auction->load(['items.proto']);

        $highest = $auction->highest_bid();
        $myBid = null;
        $available = 0;
        $coin = $auction->coin_config();

        if (logged()) {
            $account = auth();
            $myBid = auction_bid::query()
                ->where('auction_id', $auction->id)
                ->where('account', $account->memb___id)
                ->first();

            $available = coin_wallet_service::available_balance(
                $account,
                (int) $auction->coin,
                (string) $auction->id
            );
        }

        $logs = $auction->bid_logs()->order_by('created_at', 'DESC')->limit(50)->get();

        return $this->view('auction.user.show', compact(
            'auction',
            'highest',
            'myBid',
            'available',
            'coin',
            'logs'
        ))->title($auction->name);
    }

    public function bid(request $req, responder $res, auction $auction)
    {
        $data = $req->check([
            'amount' => 'required|integer|min:1',
        ], [
            'amount.required' => 'Informe o valor do lance.',
            'amount.min'      => 'Lance inválido.',
        ]);

        try {
            auction_bid_service::place(auth(), $auction, (int) $data['amount']);

            return $res->success('Lance registrado com sucesso!')->back();
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }
}
