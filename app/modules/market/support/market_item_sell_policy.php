<?php

namespace MUCRM\modules\market\support;

/**
 * Regras globais de venda do mercado de itens.
 * O admin configura uma vez em app.plugins.market_items.sell.
 */
class market_item_sell_policy
{
    /**
     * @return array{allow_normal: bool, allow_ancient: bool, allow_harmony: bool, allow_380: bool, allow_socket: bool}
     */
    public static function rules(): array
    {
        $sell = (array) config('app.plugins.market_items.sell', []);

        return [
            'allow_normal'  => (bool) ($sell['allow_normal'] ?? true),
            'allow_ancient' => (bool) ($sell['allow_ancient'] ?? true),
            'allow_harmony' => (bool) ($sell['allow_harmony'] ?? true),
            'allow_380'     => (bool) ($sell['allow_380'] ?? true),
            'allow_socket'  => (bool) ($sell['allow_socket'] ?? true),
        ];
    }

    public static function allows(array $details): bool
    {
        return self::deny_reason($details) === null;
    }

    public static function deny_reason(array $details): ?string
    {
        $rules = self::rules();

        if (!$rules['allow_normal'] && empty($details['is_excellent'])) {
            return 'O mercado não permite vender itens sem Excellent.';
        }

        if (!$rules['allow_ancient'] && !empty($details['is_ancient'])) {
            return 'O mercado não permite vender itens Ancient.';
        }

        if (!$rules['allow_harmony'] && !empty($details['harmony']['has_harmony'])) {
            return 'O mercado não permite vender itens com Harmony.';
        }

        if (!$rules['allow_380'] && !empty($details['is_380'])) {
            return 'O mercado não permite vender itens 380.';
        }

        if (!$rules['allow_socket'] && (bool) config('webshop.sockets_enabled', false) && self::has_socket($details)) {
            return 'O mercado não permite vender itens com Socket.';
        }

        return null;
    }

    private static function has_socket(array $details): bool
    {
        foreach ((array) ($details['sockets'] ?? []) as $socket) {
            $status = (string) ($socket['status'] ?? 'no_socket');

            if ($status === 'empty_socket' || $status === 'equipped') {
                return true;
            }
        }

        return false;
    }
}
