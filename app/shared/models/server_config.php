<?php

namespace MUCRM\shared\models;

use MUCRM\engine\database\schema;

class server_config extends schema
{
    protected string $table = 'serverconfig';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;
}
