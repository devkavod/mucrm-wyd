<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_category_permission extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_category_permissions';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'role_id',
        'can_view',
        'can_create_topic',
        'can_reply',
        'can_moderate',
    ];

    protected $casts = [
        'can_view'         => 'integer',
        'can_create_topic' => 'integer',
        'can_reply'        => 'integer',
        'can_moderate'     => 'integer',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    public function category()
    {
        return $this->belongs_to(forum_category::class, 'category_id', 'id');
    }

    public function role()
    {
        return $this->belongs_to(forum_role::class, 'role_id', 'id');
    }
}
