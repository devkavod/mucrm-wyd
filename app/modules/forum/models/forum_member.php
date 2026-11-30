<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_member extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_members';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'account',
        'role_id',
        'nickname',
        'avatar_path',
        'bio',
        'main_character',
        'signature_html',
        'topics_count',
        'posts_count',
        'banned_until',
        'ban_reason',
    ];

    protected $casts = [
        'topics_count' => 'integer',
        'posts_count'  => 'integer',
        'banned_until' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function role()
    {
        return $this->belongs_to(forum_role::class, 'role_id', 'id');
    }
}
