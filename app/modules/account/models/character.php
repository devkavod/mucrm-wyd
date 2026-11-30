<?php

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/** WYD table: characteres */
class character extends schema
{
    protected string $table = 'characteres';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'account_id',
        'nick',
        'level',
        'class',
        'evolution',
        'kingdom',
        'guild_id',
        'guildlevel',
        'frags',
        'total_level',
        'arena_kill',
        'kefra_frag',
        'verid_frag',
        'darkshadow_frag',
    ];

    public function account(): mixed
    {
        return $this->belongs_to(user::class, 'account_id', 'id');
    }

    public function guild(): mixed
    {
        return $this->belongs_to(guild::class, 'guild_id', 'guild');
    }
}
