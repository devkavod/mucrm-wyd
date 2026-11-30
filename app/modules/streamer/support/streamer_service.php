<?php

namespace MUCRM\modules\streamer\support;

use MUCRM\modules\account\models\user;
use MUCRM\modules\streamer\models\streamer;

class streamer_service
{
    public static function generate_token(int $length = 12): string
    {
        do {
            $token = strtoupper(bin2hex(random_bytes((int) ceil($length / 2))));
            $token = substr($token, 0, $length);
        } while (streamer::query()->where('token', $token)->exists());

        return $token;
    }

    public static function ensure_profile(user $account, ?string $token = null): streamer
    {
        $existing = streamer::query()->where('account', $account->memb___id)->first();

        if ($existing) {
            return $existing;
        }

        return streamer::create([
            'account' => $account->memb___id,
            'token'   => $token ?: self::generate_token(),
            'balance' => 0,
        ]);
    }

    public static function token_available(string $token, ?string $ignoreStreamerId = null): bool
    {
        $query = streamer::query()->where('token', $token);

        if ($ignoreStreamerId) {
            $query->where('id', '!=', $ignoreStreamerId);
        }

        return !$query->exists();
    }
}
