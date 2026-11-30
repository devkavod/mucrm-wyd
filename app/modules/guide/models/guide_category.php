<?php

namespace MUCRM\modules\guide\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class guide_category extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_guide_categories';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'icon',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function parent()
    {
        return $this->belongs_to(self::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->has_many(self::class, 'parent_id', 'id')->order_by('sort_order', 'ASC')->order_by('name', 'ASC');
    }

    public function pages()
    {
        return $this->has_many(guide_page::class, 'category_id', 'id')->order_by('sort_order', 'ASC')->order_by('title', 'ASC');
    }

    public function published_pages()
    {
        return $this->has_many(guide_page::class, 'category_id', 'id')
            ->where('status', guide_page::STATUS_PUBLISHED)
            ->order_by('sort_order', 'ASC')
            ->order_by('title', 'ASC');
    }
}
