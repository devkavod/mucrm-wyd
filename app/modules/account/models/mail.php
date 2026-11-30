<?php

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/** WYD table: correio (in-game mail) */
class mail extends schema
{
    protected string $table = 'correio';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'delivered',
        'account',
        'index',
        'effect1',
        'affect1',
        'effect2',
        'affect2',
        'effect3',
        'affect3',
    ];
}
