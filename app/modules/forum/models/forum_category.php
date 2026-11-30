<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_category extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_categories';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'icon',
        'icon_image',
        'sort_order',
        'is_active',
        'is_system',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active'  => 'integer',
        'is_system'  => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const LORENCIA_SECTION_SLUG = 'lorencia';
    public const LORENCIA_BOARD_SLUG   = 'lorencia-praca';

    public function parent()
    {
        return $this->belongs_to(self::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->has_many(self::class, 'parent_id', 'id')
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC');
    }

    public function topics()
    {
        return $this->has_many(forum_topic::class, 'category_id', 'id');
    }

    public function permissions()
    {
        return $this->has_many(forum_category_permission::class, 'category_id', 'id');
    }

    public function is_section(): bool
    {
        return $this->parent_id === null || $this->parent_id === '';
    }

    public function is_system_category(): bool
    {
        return (int) $this->is_system === 1;
    }
}
