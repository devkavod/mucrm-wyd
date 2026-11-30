<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class shop_offer extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_shop_offers';

    protected bool $timestamps = false;

    protected $fillable = [
        'sub_category_id',
        'item_proto_id',
        'price',
        'fenrir_type',
        'active',
    ];

    public function category()
    {
        return $this->belongs_to(shop_category::class, 'category_id', 'id');
    }

    public function subCategory()
    {
        return $this->belongs_to(shop_sub_category::class, 'sub_category_id', 'id');
    }

    public function proto()
    {
        return $this->belongs_to(shop_item::class, "item_proto_id", "id");
    }
}
