<?php

namespace MUCRM\shared\models;

use MUCRM\engine\database\schema;

class balance extends schema
{
    protected string $table = 'balanceamento';

    protected string $primaryKey = 'index';

    protected bool $timestamps = false;
}
