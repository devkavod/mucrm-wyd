<?php

namespace MUCRM\shared\models;

use MUCRM\engine\database\schema;

class game_event extends schema
{
    protected string $table = 'evento';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;
}
