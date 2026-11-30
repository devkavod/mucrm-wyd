<?php

namespace MUCRM\modules\donate\support;

use MUCRM\modules\donate\models\{donation, donation_promotion_item};
use MUCRM\modules\prizes\support\player_prize_service;

class promotion_gift_service
{
    /**
     * Entrega brindes da faixa ativa: quantity=5 → 5 linhas em Meus Prêmios.
     * Deve rodar dentro da mesma transação do approve.
     */
    public static function grant_for_donation(donation $order): int
    {
        $tier = promotion_resolver::tier_for((float) $order->price);
        if (!$tier) {
            return 0;
        }

        $items = donation_promotion_item::query()
            ->where('promotion_id', $tier->id)
            ->order_by('sort_order', 'ASC')
            ->get();

        if (count($items) === 0) {
            return 0;
        }

        $account = (string) $order->account;
        $granted = 0;

        foreach ($items as $item) {
            $qty = max(1, (int) ($item->quantity ?? 1));
            $payload = $item->attribute_payload();

            for ($i = 0; $i < $qty; $i++) {
                player_prize_service::grant_item($account, $payload);
                $granted++;
            }
        }

        return $granted;
    }
}
