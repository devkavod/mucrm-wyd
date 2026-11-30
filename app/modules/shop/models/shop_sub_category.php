<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class shop_sub_category extends schema
{
    use has_uuids;

    protected string $table = "mucrm_shop_sub_categories";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = ['id', 'name', 'slug', 'category_id', 'active', 'order_view', 'level', 'luck', 'skill', 'aditional', 'excellent_count', 'max_sockets', 'tax_excellent', 'tax_luck', 'tax_skill', 'tax_level'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongs_to(shop_category::class, 'category_id', 'id');
    }

    public function items()
    {
        return $this->has_many(shop_offer::class, 'sub_category_id', 'id');
    }
}
