<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\post\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class post_comment extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_post_comments';

    protected bool $timestamps = false;

    /** @var array */
    protected $fillable = [
        'post_id',
        'memb___id',
        'comment',
    ];

    /**  @var array */
    protected $casts = [
        'post_id'    => 'string',
        'memb___id'  => 'string',
        'created_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongs_to(post::class, 'post_id', 'id');
    }
}
