<?php

namespace MUCRM\modules\donate\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class donation_promotion extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_donation_promotions';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'min_amount',
        'max_amount',
        'multiplier',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'min_amount' => 'float',
        'max_amount' => 'float',
        'multiplier' => 'float',
        'active'     => 'boolean',
        'sort_order' => 'integer',
    ];

    public function items()
    {
        return $this->has_many(donation_promotion_item::class, 'promotion_id', 'id');
    }
}
