<?php

namespace MUCRM\modules\guide\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class guide_page extends schema
{
    use has_uuids;

    public const STATUS_DRAFT       = 'draft';
    public const STATUS_PUBLISHED   = 'published';
    public const STATUS_UNPUBLISHED = 'unpublished';

    protected string $table = 'mucrm_guide_pages';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'content',
        'status',
        'sort_order',
        'published_at',
    ];

    protected $casts = [
        'sort_order'   => 'integer',
        'published_at' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function category()
    {
        return $this->belongs_to(guide_category::class, 'category_id', 'id');
    }

    public function is_published(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT       => 'Rascunho',
            self::STATUS_PUBLISHED   => 'Publicada',
            self::STATUS_UNPUBLISHED => 'Despublicada',
        ];
    }
}
