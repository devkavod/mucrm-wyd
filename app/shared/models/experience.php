<?php

namespace MUCRM\shared\models;

use MUCRM\engine\database\schema;

class experience extends schema
{
    protected string $table = 'expbase';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;
}
