<?php

namespace MUCRM\modules\streamer\support;

use MUCRM\modules\account\models\user;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\streamer\models\streamer;

class commission_service
{
    /**
     * Grava snapshot de comissão e credita saldo do streamer uma única vez.
     * Deve ser chamado dentro da mesma transação do approve (com lock na doação).
     */
    public static function apply_if_needed(donation $donation): bool
    {
        if ($donation->status !== 'approved') {
            return false;
        }

        // Já creditado — evita duplicidade
        if ($donation->streamer_commission !== null && (float) $donation->streamer_commission > 0) {
            return false;
        }

        $token = strtoupper(trim((string) ($donation->streamer_token ?? '')));
        if ($token === '' && empty($donation->streamer_id)) {
            return false;
        }

        $streamer = null;
        if (!empty($donation->streamer_id)) {
            $streamer = streamer::query()
                ->where('id', $donation->streamer_id)
                ->lock_for_update()
                ->first();
        }

        if (!$streamer && $token !== '') {
            $streamer = streamer::query()
                ->where('token', $token)
                ->lock_for_update()
                ->first();
        }

        if (!$streamer) {
            return false;
        }

        $account = user::query()->where('memb___id', $streamer->account)->first();
        if (!$account || !(int) ($account->streamer_active ?? 0)) {
            return false;
        }

        $percentage = round((float) ($account->streamer_percentage ?? 0), 2);
        if ($percentage <= 0) {
            return false;
        }

        $commission = round(((float) $donation->price) * ($percentage / 100), 2);
        if ($commission <= 0) {
            return false;
        }

        $donation->streamer_id = $streamer->id;
        $donation->streamer_token = $streamer->token;
        $donation->streamer_percentage = $percentage;
        $donation->streamer_commission = $commission;
        $donation->save();

        $streamer->balance = round((float) $streamer->balance + $commission, 2);
        $streamer->save();

        return true;
    }

    /**
     * Resolve streamer ativo a partir do token (para o checkout).
     */
    public static function resolve_active_by_token(?string $token): ?streamer
    {
        $token = strtoupper(trim((string) $token));
        if ($token === '') {
            return null;
        }

        $streamer = streamer::query()->where('token', $token)->first();
        if (!$streamer) {
            return null;
        }

        $account = user::query()->where('memb___id', $streamer->account)->first();
        if (!$account || !(int) ($account->streamer_active ?? 0)) {
            return null;
        }

        return $streamer;
    }
}
