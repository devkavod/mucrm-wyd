<?php

namespace MUCRM\modules\auction\support;

use MUCRM\modules\auction\models\auction;
use MUCRM\modules\auction\models\auction_bid;
use MUCRM\modules\auction\models\auction_bid_log;
use MUCRM\shared\services\coins\coin_wallet_service;

class auction_bid_service
{
    public static function place($account, auction $auction, int $amount): auction_bid
    {
        return \DB::transaction(function () use ($account, $auction, $amount) {
            $lockedAuction = auction::query()
                ->where('id', $auction->id)
                ->lock_for_update()
                ->first();

            if (!$lockedAuction instanceof auction || !$lockedAuction->is_open_for_bids()) {
                throw new \Exception('Este leilão não está aberto para lances.');
            }

            if ($amount < (int) $lockedAuction->min_bid) {
                throw new \Exception('O lance mínimo é ' . (int) $lockedAuction->min_bid . '.');
            }

            $highest = auction_bid::query()
                ->where('auction_id', $lockedAuction->id)
                ->order_by('amount', 'DESC')
                ->lock_for_update()
                ->first();

            if ($highest && $amount <= (int) $highest->amount) {
                throw new \Exception('Seu lance deve ser maior que ' . (int) $highest->amount . '.');
            }

            $coinIndex = (int) $lockedAuction->coin;
            $coin = coin_wallet_service::config($coinIndex);

            if (!$coin) {
                throw new \Exception('Moeda do leilão inválida.');
            }

            // Lock carteira e calcula disponível excluindo o próprio lance atual neste leilão.
            coin_wallet_service::resolve_model($account, $coin, true);

            $available = coin_wallet_service::available_balance(
                $account,
                $coinIndex,
                (string) $lockedAuction->id
            );

            if ($amount > $available) {
                throw new \Exception(
                    'Saldo disponível insuficiente. Disponível: ' . $available . ' ' . ($coin['name'] ?? 'moedas') . '.'
                );
            }

            $existing = auction_bid::query()
                ->where('auction_id', $lockedAuction->id)
                ->where('account', $account->memb___id)
                ->lock_for_update()
                ->first();

            if ($existing) {
                $existing->amount = $amount;
                $existing->save();
                $bid = $existing;
            } else {
                $bid = auction_bid::create([
                    'auction_id' => $lockedAuction->id,
                    'account'    => $account->memb___id,
                    'amount'     => $amount,
                ]);
            }

            auction_bid_log::create([
                'auction_id' => $lockedAuction->id,
                'account'    => $account->memb___id,
                'amount'     => $amount,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return $bid;
        });
    }
}
