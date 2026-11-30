<?php

namespace MUCRM\modules\raffle\support;

use MUCRM\modules\account\models\memb_stat;

class raffle_online_service
{
    /**
     * Lista fresca de contas online elegíveis (1 linha por conta).
     *
     * @return array<int, array{account: string, character_name: ?string, server_name: ?string}>
     */
    public static function eligible_accounts(): array
    {
        $rows = memb_stat::query()
            ->select(
                'MEMB_STAT.memb___id as account',
                'MEMB_STAT.ServerName as server_name',
                'AccountCharacter.GameIDC as character_name'
            )
            ->left_join('AccountCharacter', 'AccountCharacter.Id', '=', 'MEMB_STAT.memb___id')
            ->where('MEMB_STAT.ConnectStat', 1)
            ->get();

        $out = [];
        $seen = [];

        foreach ($rows as $row) {
            $account = trim((string) ($row->account ?? ''));
            if ($account === '' || isset($seen[$account])) {
                continue;
            }

            $seen[$account] = true;
            $out[] = [
                'account'         => $account,
                'character_name'  => $row->character_name ? (string) $row->character_name : null,
                'server_name'     => $row->server_name ? (string) $row->server_name : null,
            ];
        }

        return $out;
    }

    public static function online_count(): int
    {
        return count(self::eligible_accounts());
    }
}
