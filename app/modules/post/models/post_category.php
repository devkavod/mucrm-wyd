<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\post\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class post_category extends schema
{
    use has_uuids;

    protected string $table = "mucrm_post_categories";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = [
        'name',
        'slug',
        'color_tag',
        'active',
    ];

    protected $casts = [
        'active'     => 'boolean',
        'created_at' => 'datetime',
    ];

    public function posts()
    {
        return $this->has_many(post::class, 'category_id', 'id');
    }

}
