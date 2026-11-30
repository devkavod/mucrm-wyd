<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_topic extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_topics';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'category_id',
        'account',
        'title',
        'slug',
        'label',
        'tag_id',
        'is_pinned',
        'is_locked',
        'locked_by',
        'staff_locked',
        'views_count',
        'replies_count',
        'last_post_at',
        'last_post_account',
    ];

    protected $casts = [
        'is_pinned'     => 'integer',
        'is_locked'     => 'integer',
        'staff_locked'  => 'integer',
        'views_count'   => 'integer',
        'replies_count' => 'integer',
        'last_post_at'  => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public function category()
    {
        return $this->belongs_to(forum_category::class, 'category_id', 'id');
    }

    public function tag()
    {
        return $this->belongs_to(forum_tag::class, 'tag_id', 'id');
    }

    public function posts()
    {
        // Mensagem de abertura sempre primeiro (ver topic_handler::show sobre o empate de created_at)
        return $this->has_many(forum_post::class, 'topic_id', 'id')
            ->order_by('is_first', 'DESC')
            ->order_by('created_at', 'ASC')
            ->order_by('id', 'ASC');
    }

    public function first_post()
    {
        return $this->has_one(forum_post::class, 'topic_id', 'id')->where('is_first', 1);
    }

    public function is_locked_topic(): bool
    {
        return (int) $this->is_locked === 1;
    }

    public function is_pinned_topic(): bool
    {
        return (int) $this->is_pinned === 1;
    }
}
