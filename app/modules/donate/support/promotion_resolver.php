<?php

namespace MUCRM\modules\donate\support;

use MUCRM\modules\donate\models\donation_promotion;

class promotion_resolver
{
    /**
     * Retorna a faixa ativa para o valor (ou null).
     */
    public static function tier_for(float $amount): ?donation_promotion
    {
        if (!config('user.donation.promotions_active', false)) {
            return null;
        }

        $amount = round($amount, 2);

        return donation_promotion::query()
            ->where('active', 1)
            ->where('min_amount', '<=', $amount)
            ->where('max_amount', '>=', $amount)
            ->order_by('sort_order', 'ASC')
            ->order_by('min_amount', 'ASC')
            ->first();
    }

    /**
     * Retorna o multiplicador ativo para o valor informado (1.0 se não houver faixa).
     */
    public static function multiplier_for(float $amount): float
    {
        $tier = self::tier_for($amount);
        if (!$tier) {
            return 1.0;
        }

        $multiplier = (float) $tier->multiplier;

        return $multiplier > 0 ? round($multiplier, 2) : 1.0;
    }

    /**
     * Calcula quantas moedas serão creditadas para o valor doado.
     */
    public static function coins_for(float $amount): float
    {
        return round($amount * self::multiplier_for($amount), 2);
    }

    /**
     * Faixas ativas para o simulador público (com brindes + proto).
     */
    public static function active_tiers(): array
    {
        if (!config('user.donation.promotions_active', false)) {
            return [];
        }

        return donation_promotion::query()
            ->with(['items.proto'])
            ->where('active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('min_amount', 'ASC')
            ->get()
            ->get_items();
    }
}
