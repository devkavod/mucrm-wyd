<?php

namespace MUCRM\modules\donate\support;

use MUCRM\modules\account\models\user;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\streamer\support\commission_service;
use MUCRM\shared\services\coins\coin_wallet_service;

/**
 * Libera a doação aprovada: moedas, comissão de streamer e brindes.
 * Independente do gateway — Mercado Pago e InfinitePay usam o mesmo caminho.
 */
class donation_fulfillment_service
{
    /**
     * Aprova e entrega se ainda estiver pending (lock + idempotente).
     *
     * @param  array<string, mixed>  $attributes  Campos extras do gateway (payment_id, slug, etc.)
     */
    public static function approve(donation $order, array $attributes = []): bool
    {
        if ($order->status !== 'pending') {
            return false;
        }

        $payload = array_merge($attributes, ['status' => 'approved']);
        $order->update($payload);
        $order->status = 'approved';

        self::credit_coins($order);
        commission_service::apply_if_needed($order);
        promotion_gift_service::grant_for_donation($order);

        return true;
    }

    private static function credit_coins(donation $order): void
    {
        $coinAmount = promotion_resolver::coins_for((float) $order->price);
        $coin = config("user.coins.{$order->coin_id}");

        if (!$coin || empty($coin['table']) || empty($coin['column'])) {
            throw new \RuntimeException('Configuração de moeda da doação inválida.');
        }

        $accountId = (string) ($order->account ?? '');
        $account = $accountId !== ''
            ? user::query()->where('memb___id', $accountId)->first()
            : null;

        if (!$account) {
            throw new \RuntimeException('Conta da doação não encontrada.');
        }

        $model = coin_wallet_service::resolve_model($account, $coin, true);

        if (!$model) {
            if (($coin['table'] ?? '') === 'CashShopData') {
                $account->cash_shop_data()->create([
                    'AccountID'     => $account->memb___id,
                    $coin['column'] => $coinAmount,
                ]);

                return;
            }

            if (($coin['table'] ?? '') === 'PcPointData') {
                $account->pc_point_data()->create([
                    'AccountID'     => $account->memb___id,
                    $coin['column'] => $coinAmount,
                ]);

                return;
            }

            throw new \RuntimeException('Carteira de crédito da doação não encontrada.');
        }

        $model->{$coin['column']} = (int) ($model->{$coin['column']} ?? 0) + $coinAmount;
        $model->save();
    }
}
