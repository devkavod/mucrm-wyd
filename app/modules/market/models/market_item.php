<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\market\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\account\models\user;
use MUCRM\modules\shop\models\shop_item;

class market_item extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_market_items';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'username',
        'item_proto_id',
        'item_hex',
        'price',
        'tooltip',
        'tooltip_html',
        'details',
    ];

    protected $tooltip = [];

    public function proto()
    {
        return $this->belongs_to(shop_item::class, "item_proto_id", "id");
    }

    public function user()
    {
        return $this->has_one(user::class, 'memb___id', 'username');
    }
}
