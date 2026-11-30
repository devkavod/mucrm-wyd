<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class shop_combo_package extends schema
{
    use has_uuids;

    protected string $table = "mucrm_shop_combo_packages";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = [
        'id',
        'sub_category_id',
        'image',
        'name',
        'slug',
        'active',
        'level',
        'luck',
        'skill',
        'aditional',
        'socket_1',
        'socket_2',
        'socket_3',
        'socket_4',
        'socket_5',
        'item_380_active',
        'harmony_opt',
        'elemental_opt',
        'ancient_opt',
        'price',
    ];

    protected $casts = [
        'active'          => 'boolean',
        'socket_1'        => 'integer',
        'socket_2'        => 'integer',
        'socket_3'        => 'integer',
        'socket_4'        => 'integer',
        'socket_5'        => 'integer',
        'item_380_active' => 'boolean',
        'harmony_opt'     => 'integer',
        'elemental_opt'   => 'integer',
        'ancient_opt'     => 'integer',
        'price'           => 'integer',
    ];

    public function subCategory()
    {
        return $this->belongs_to(shop_combo_sub_category::class, 'sub_category_id', 'id');
    }

    public function items()
    {
        return $this->has_many(shop_combo_package_item::class, 'package_id', 'id');
    }
}
