<?php

namespace MUCRM\modules\prizes\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\shop\models\shop_item;

class player_prize extends schema
{
    use has_uuids;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CLAIMED = 'claimed';

    protected string $table = 'mucrm_player_prizes';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'account',
        'item_proto_id',
        'item_level',
        'item_luck',
        'item_skill',
        'item_aditional',
        'item_excellent',
        'item_380_active',
        'item_harmony_opt',
        'item_ancient_opt',
        'socket_1',
        'socket_2',
        'socket_3',
        'socket_4',
        'socket_5',
        'status',
        'received_at',
        'claimed_at',
    ];

    protected $casts = [
        'item_proto_id'    => 'integer',
        'item_level'       => 'integer',
        'item_luck'        => 'integer',
        'item_skill'       => 'integer',
        'item_aditional'   => 'integer',
        'item_excellent'   => 'integer',
        'item_380_active'  => 'integer',
        'item_harmony_opt' => 'integer',
        'item_ancient_opt' => 'integer',
        'socket_1'         => 'integer',
        'socket_2'         => 'integer',
        'socket_3'         => 'integer',
        'socket_4'         => 'integer',
        'socket_5'         => 'integer',
        'received_at'      => 'datetime',
        'claimed_at'       => 'datetime',
    ];

    public function proto()
    {
        return $this->belongs_to(shop_item::class, 'item_proto_id', 'id');
    }

    public function is_pending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
