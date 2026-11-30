<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\package\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class package extends schema
{
    use has_uuids;

    protected string $table = "mucrm_packages";

    protected string $primaryKey = "id";

    protected $fillable = [
        'title',
        'description',
        'image',
        'coin_discount',
        'type',
        'price',
        'quantity_coin',
        'quantity_vip',
        'active',
        'type_coin',
        'type_vip',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
