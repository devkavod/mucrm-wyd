<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\roulette\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\shop\models\shop_item;

class roulette_prize extends schema
{
    use has_uuids;

    protected string $table = "mucrm_roulette_prizes";

    protected string $primaryKey = "id";

    protected $fillable = [
        'name',
        'image',
        'type',
        'quantity',
        'type_coin',
        'type_vip',
        'probability',
        'rarity',
        'active',
        'sort_order',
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
    ];

    protected $casts = [
        'active'           => 'boolean',
        'quantity'         => 'integer',
        'type_coin'        => 'integer',
        'type_vip'         => 'integer',
        'probability'      => 'float',
        'sort_order'       => 'integer',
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
    ];

    public function proto()
    {
        return $this->belongs_to(shop_item::class, 'item_proto_id', 'id');
    }

    public function isTroll(): bool
    {
        return in_array($this->type, ['troll', 'none'], true);
    }

    public function is_item(): bool
    {
        return $this->type === 'item';
    }

    public function display_image_url(): string
    {
        if ($this->is_item()) {
            $proto = $this->relation_loaded('proto') ? ($this->relations['proto'] ?? null) : $this->proto;

            // belongs_to::get() / load pode devolver Collection em alguns fluxos — normaliza
            if ($proto instanceof \MUCRM\engine\eloquent\relations\collection) {
                $proto = $proto->first();
            }

            if (!$proto && !empty($this->item_proto_id)) {
                $proto = shop_item::find($this->item_proto_id);
            }

            if ($proto && !empty($proto->image)) {
                return item_image($proto->image);
            }
        }

        if (!empty($this->image)) {
            return asset('platform/roulette/' . $this->image);
        }

        return '';
    }
}
