<?php

namespace MUCRM\modules\auction\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class auction extends schema
{
    use has_uuids;

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_ACTIVE    = 'active';
    public const STATUS_FINISHED  = 'finished';
    public const STATUS_CANCELLED = 'cancelled';

    protected string $table = 'mucrm_auctions';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'name',
        'image',
        'description',
        'coin',
        'min_bid',
        'ends_at',
        'status',
        'winner_account',
        'winning_bid',
        'settled_at',
    ];

    protected $casts = [
        'coin'        => 'integer',
        'min_bid'     => 'integer',
        'winning_bid' => 'integer',
        'ends_at'     => 'datetime',
        'settled_at'  => 'datetime',
    ];

    public function items()
    {
        return $this->has_many(auction_item::class, 'auction_id', 'id');
    }

    public function bids()
    {
        return $this->has_many(auction_bid::class, 'auction_id', 'id');
    }

    public function bid_logs()
    {
        return $this->has_many(auction_bid_log::class, 'auction_id', 'id');
    }

    public function is_open_for_bids(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        $endsAt = $this->ends_at;

        if ($endsAt instanceof \DateTimeInterface) {
            return $endsAt->getTimestamp() > time();
        }

        return strtotime((string) $endsAt) > time();
    }

    public function has_bids(): bool
    {
        return $this->bids()->exists();
    }

    public function highest_bid(): ?auction_bid
    {
        return $this->bids()->order_by('amount', 'DESC')->first();
    }

    public function coin_config(): ?array
    {
        return config('user.coins')[(int) $this->coin] ?? null;
    }

    public function image_url(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        return (string) src('platform/auctions/' . $this->image);
    }
}
