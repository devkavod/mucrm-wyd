<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\post\models;

use MUCRM\engine\database\schema;

class post extends schema
{
    protected string $table = "mucrm_posts";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'content',
        'image',
        'view_count',
        'active_comment',
        'active',
    ];

    protected $casts = [
        'view_count'     => 'integer',
        'active_comment' => 'boolean',
        'active'         => 'boolean',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    public function category()
    {
        return $this->belongs_to(post_category::class, 'category_id', 'id');
    }

    public function comments()
    {
        return $this->has_many(post_comment::class, 'post_id', 'id');
    }
}
