<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_tag extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_tags';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'name',
        'slug',
        'color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active'  => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function topics()
    {
        return $this->has_many(forum_topic::class, 'tag_id', 'id');
    }

    public function is_active_tag(): bool
    {
        return (int) $this->is_active === 1;
    }

    public function css_color(): string
    {
        $color = trim((string) ($this->color ?? ''));
        if ($color === '' || ($color[0] ?? '') !== '#' || !preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) {
            return '#4ade80';
        }

        return $color;
    }
}
