<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_post extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_posts';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'topic_id',
        'account',
        'body_html',
        'is_first',
        'likes_count',
    ];

    protected $casts = [
        'is_first'    => 'integer',
        'likes_count' => 'integer',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function topic()
    {
        return $this->belongs_to(forum_topic::class, 'topic_id', 'id');
    }

    public function likes()
    {
        return $this->has_many(forum_post_like::class, 'post_id', 'id');
    }

    public function is_first_post(): bool
    {
        return (int) $this->is_first === 1;
    }
}
