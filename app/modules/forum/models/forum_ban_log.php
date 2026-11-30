<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_ban_log extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_ban_logs';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'target_account',
        'moderator_account',
        'action',
        'reason',
        'duration_days',
        'banned_until',
        'created_at',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'banned_until'  => 'datetime',
        'created_at'    => 'datetime',
    ];
}
