<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_post_like extends schema
{
    use has_uuids;

    public bool $timestamps = false;

    protected string $table = 'mucrm_forum_post_likes';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'post_id',
        'account',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongs_to(forum_post::class, 'post_id', 'id');
    }
}
