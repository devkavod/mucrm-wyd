<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class shop_category extends schema
{
    use has_uuids;

    protected string $table = "mucrm_shop_categories";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = [
        'id',
        'name',
        'slug',
        'description',
        'active',
        'order_view',
        'repeat_socket',
        'socket_active',
        'use_380_active',
        'harmony_active',
        'elemental_active',
        'ancient_active',
        'ancient_mode',
        'coin_discount',
    ];

    protected $casts = [
        'active'           => 'boolean',
        'socket_active'    => 'boolean',
        'use_380_active'   => 'boolean',
        'harmony_active'   => 'boolean',
        'elemental_active' => 'boolean',
        'ancient_active'   => 'boolean',
    ];

    public function sub_categories()
    {
        return $this->has_many(shop_sub_category::class, 'category_id', 'id');
    }
}
