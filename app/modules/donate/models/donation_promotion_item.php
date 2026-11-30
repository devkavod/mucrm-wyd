<?php

namespace MUCRM\modules\donate\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\shop\models\shop_item;

class donation_promotion_item extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_donation_promotion_items';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'promotion_id',
        'item_proto_id',
        'quantity',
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
        'sort_order',
    ];

    protected $casts = [
        'item_proto_id'    => 'integer',
        'quantity'         => 'integer',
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
        'sort_order'       => 'integer',
    ];

    public function promotion()
    {
        return $this->belongs_to(donation_promotion::class, 'promotion_id', 'id');
    }

    public function proto()
    {
        return $this->belongs_to(shop_item::class, 'item_proto_id', 'id');
    }

    public function attribute_payload(): array
    {
        return [
            'item_proto_id'    => (int) $this->item_proto_id,
            'item_level'       => (int) $this->item_level,
            'item_luck'        => (int) $this->item_luck,
            'item_skill'       => (int) $this->item_skill,
            'item_aditional'   => (int) $this->item_aditional,
            'item_excellent'   => (int) $this->item_excellent,
            'item_380_active'  => (int) $this->item_380_active,
            'item_harmony_opt' => (int) $this->item_harmony_opt,
            'item_ancient_opt' => (int) $this->item_ancient_opt,
            'socket_1'         => (int) $this->socket_1,
            'socket_2'         => (int) $this->socket_2,
            'socket_3'         => (int) $this->socket_3,
            'socket_4'         => (int) $this->socket_4,
            'socket_5'         => (int) $this->socket_5,
        ];
    }
}
