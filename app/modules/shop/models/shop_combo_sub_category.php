<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class shop_combo_sub_category extends schema
{
    use has_uuids;

    protected string $table = "mucrm_shop_combo_sub_categories";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = [
        'id',
        'category_id',
        'name',
        'slug',
        'order_view',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongs_to(shop_combo_category::class, 'category_id', 'id');
    }

    public function packages()
    {
        return $this->has_many(shop_combo_package::class, 'sub_category_id', 'id');
    }
}
