<?php

namespace MUCRM\modules\auction\models;

use MUCRM\engine\database\schema;

class auction_bid_log extends schema
{
    protected string $table = 'mucrm_auction_bid_logs';

    protected string $primaryKey = 'id';

    public $incrementing = true;

    protected bool $timestamps = false;

    protected $fillable = [
        'auction_id',
        'account',
        'amount',
        'created_at',
    ];

    protected $casts = [
        'amount'     => 'integer',
        'created_at' => 'datetime',
    ];

    public function auction()
    {
        return $this->belongs_to(auction::class, 'auction_id', 'id');
    }
}
