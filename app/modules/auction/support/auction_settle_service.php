<?php

namespace MUCRM\modules\auction\support;

use MUCRM\modules\account\models\user;
use MUCRM\modules\auction\models\auction;
use MUCRM\modules\auction\models\auction_bid;
use MUCRM\modules\prizes\support\player_prize_service;
use MUCRM\shared\services\coins\coin_wallet_service;

class auction_settle_service
{
    /**
     * Finaliza o leilão (idempotente). Retorna o leilão atualizado.
     */
    public static function settle(auction $auction): auction
    {
        return \DB::transaction(function () use ($auction) {
            $locked = auction::query()
                ->where('id', $auction->id)
                ->lock_for_update()
                ->first();

            if (!$locked instanceof auction) {
                throw new \Exception('Leilão não encontrado.');
            }

            if (in_array($locked->status, [auction::STATUS_FINISHED, auction::STATUS_CANCELLED], true)) {
                return $locked;
            }

            if (!in_array($locked->status, [auction::STATUS_ACTIVE, auction::STATUS_DRAFT], true)) {
                throw new \Exception('Status do leilão inválido para finalização.');
            }

            $bids = auction_bid::query()
                ->where('auction_id', $locked->id)
                ->order_by('amount', 'DESC')
                ->order_by('updated_at', 'ASC')
                ->lock_for_update()
                ->get();

            $winnerAccount = null;
            $winningBid = null;

            foreach ($bids as $bid) {
                $account = user::where('memb___id', $bid->account)->first();

                if (!$account) {
                    continue;
                }

                $coin = coin_wallet_service::config((int) $locked->coin);

                if (!$coin) {
                    continue;
                }

                $wallet = coin_wallet_service::resolve_model($account, $coin, true);
                $raw = $wallet ? (int) ($wallet->{$coin['column']} ?? 0) : 0;
                $amount = (int) $bid->amount;

                if (!$wallet || $raw < $amount) {
                    continue;
                }

                $wallet->{$coin['column']} = $raw - $amount;
                $wallet->save();

                $winnerAccount = (string) $bid->account;
                $winningBid = $amount;

                $items = $locked->items()->order_by('sort_order', 'ASC')->get();

                foreach ($items as $item) {
                    player_prize_service::grant_item($winnerAccount, $item->attribute_payload());
                }

                break;
            }

            $locked->status = auction::STATUS_FINISHED;
            $locked->winner_account = $winnerAccount;
            $locked->winning_bid = $winningBid;
            $locked->settled_at = date('Y-m-d H:i:s');
            $locked->save();

            return $locked;
        });
    }

    public static function cancel(auction $auction): auction
    {
        return \DB::transaction(function () use ($auction) {
            $locked = auction::query()
                ->where('id', $auction->id)
                ->lock_for_update()
                ->first();

            if (!$locked) {
                throw new \Exception('Leilão não encontrado.');
            }

            if (in_array($locked->status, [auction::STATUS_FINISHED, auction::STATUS_CANCELLED], true)) {
                return $locked;
            }

            $locked->status = auction::STATUS_CANCELLED;
            $locked->settled_at = date('Y-m-d H:i:s');
            $locked->save();

            return $locked;
        });
    }
}
