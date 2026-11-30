<?php

namespace MUCRM\shared\services\coins;

use MUCRM\modules\auction\models\auction;
use MUCRM\modules\auction\models\auction_bid;

/**
 * Moedas comprometidas em lances vigentes de leilões abertos.
 */
class coin_commitment_service
{
    /**
     * Soma dos lances atuais da conta em leilões active (ainda não finalizados/cancelados).
     */
    public static function committed(string $account, int $coinIndex, ?string $excludeAuctionId = null): int
    {
        $auctionQuery = auction::query()
            ->where('status', auction::STATUS_ACTIVE)
            ->where('coin', $coinIndex);

        if ($excludeAuctionId) {
            $auctionQuery->where('id', '!=', $excludeAuctionId);
        }

        $auctionIds = [];

        foreach ($auctionQuery->select('id')->get() as $row) {
            $auctionIds[] = $row->id;
        }

        if ($auctionIds === []) {
            return 0;
        }

        return (int) auction_bid::query()
            ->where('account', $account)
            ->where_in('auction_id', $auctionIds)
            ->select('amount')
            ->get()
            ->sum('amount');
    }
}
