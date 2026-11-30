<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class shop_combo_package_item extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_shop_combo_package_items';

    protected bool $timestamps = false;

    protected $fillable = [
        'package_id',
        'item_proto_id',
        'quantity',
        'excellent',
    ];

    public function package()
    {
        return $this->belongs_to(shop_combo_package::class, 'package_id', 'id');
    }

    public function proto()
    {
        return $this->belongs_to(shop_item::class, "item_proto_id", "id");
    }
}
