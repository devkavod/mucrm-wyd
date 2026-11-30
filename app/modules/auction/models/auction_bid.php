<?php

namespace MUCRM\modules\auction\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class auction_bid extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_auction_bids';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'auction_id',
        'account',
        'amount',
    ];

    protected $casts = [
        'amount'     => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function auction()
    {
        return $this->belongs_to(auction::class, 'auction_id', 'id');
    }
}
