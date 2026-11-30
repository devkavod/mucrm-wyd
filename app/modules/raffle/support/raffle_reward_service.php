<?php

namespace MUCRM\modules\raffle\support;

use MUCRM\engine\date_time\time;
use MUCRM\modules\account\models\user;
use MUCRM\modules\prizes\support\player_prize_service;
use MUCRM\modules\raffle\models\{raffle, raffle_winner};

class raffle_reward_service
{
    /**
     * Entrega o prêmio ao ganhador. Idempotente: não reentrega se já delivered.
     */
    public static function deliver(raffle $raffle, raffle_winner $winner): void
    {
        if ($winner->delivery_status === raffle_winner::DELIVERY_DELIVERED) {
            return;
        }

        $account = user::query()
            ->where('memb___id', $winner->account)
            ->first();

        if (!$account) {
            throw new \RuntimeException('Conta do ganhador não encontrada.');
        }

        if ($raffle->prize_type === raffle::PRIZE_COIN) {
            self::credit_coin($account, (int) $raffle->coin_id, (int) $raffle->prize_amount);
        } elseif ($raffle->prize_type === raffle::PRIZE_VIP) {
            self::credit_vip($account, (int) $raffle->vip_type, (int) $raffle->prize_amount);
        } elseif ($raffle->prize_type === raffle::PRIZE_ITEM) {
            self::credit_item($winner->account, $raffle);
        } else {
            throw new \RuntimeException('Tipo de prêmio não suportado.');
        }

        $winner->delivery_status = raffle_winner::DELIVERY_DELIVERED;
        $winner->delivery_error = null;
        $winner->delivered_at = date('Y-m-d H:i:s');
        $winner->save();
    }

    /**
     * quantity (prize_amount) = N linhas em Meus Prêmios.
     */
    public static function credit_item(string $account, raffle $raffle): void
    {
        if ((int) $raffle->item_proto_id <= 0) {
            throw new \RuntimeException('Item do sorteio não configurado.');
        }

        $qty = max(1, (int) $raffle->prize_amount);
        $payload = $raffle->attribute_payload();

        for ($i = 0; $i < $qty; $i++) {
            player_prize_service::grant_item($account, $payload);
        }
    }

    public static function credit_coin(user $account, int $coinId, int $amount): void
    {
        if ($amount <= 0) {
            throw new \RuntimeException('Quantidade de moedas inválida.');
        }

        $coin = config('user.coins.' . $coinId) ?? config('user.coins')[$coinId] ?? null;
        if (!$coin) {
            throw new \RuntimeException('Moeda configurada inválida.');
        }

        if ($coin['table'] === 'CashShopData') {
            $model = $account->cash_shop_data()->lock_for_update()->first()
                ?: $account->cash_shop_data()->create(['AccountID' => $account->memb___id]);
        } elseif ($coin['table'] === 'PcPointData') {
            $model = $account->pc_point_data()->lock_for_update()->first()
                ?: $account->pc_point_data()->create(['AccountID' => $account->memb___id]);
        } else {
            $model = user::query()
                ->where('memb___id', $account->memb___id)
                ->lock_for_update()
                ->first();
        }

        if (!$model) {
            throw new \RuntimeException('Destino de crédito de moedas não encontrado.');
        }

        $model->{$coin['column']} = (int) ($model->{$coin['column']} ?? 0) + $amount;
        $model->save();
    }

    public static function credit_vip(user $account, int $vipType, int $days): void
    {
        if ($days <= 0) {
            throw new \RuntimeException('Quantidade de dias VIP inválida.');
        }

        if ($vipType <= 0) {
            throw new \RuntimeException('Plano VIP inválido.');
        }

        $vip = config('app.vip');
        $types = $vip['types'] ?? [];
        if (!array_key_exists($vipType, $types)) {
            throw new \RuntimeException('Plano VIP não existe na configuração.');
        }

        $locked = user::query()
            ->where('memb___id', $account->memb___id)
            ->lock_for_update()
            ->first();

        if (!$locked) {
            throw new \RuntimeException('Conta do ganhador não encontrada.');
        }

        // Mesma regra de package/roulette: se VIP ativo, soma na expiração; senão começa agora.
        $hasFuture = false;
        if (!empty($locked->AccountExpireDate)) {
            try {
                $hasFuture = time::parse($locked->AccountExpireDate)->is_future();
            } catch (\Throwable) {
                $hasFuture = false;
            }
        }

        $expire = $hasFuture
            ? time::parse($locked->AccountExpireDate)->add_days($days)
            : time::now()->add_days($days);

        $locked->AccountExpireDate = $expire;
        $locked->{$vip['column']} = $vipType;
        $locked->save();
    }
}
