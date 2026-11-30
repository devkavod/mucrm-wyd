<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class download extends schema
{
    use has_uuids;

    protected string $table = "mucrm_downloads";

    protected bool $timestamps = false;

    protected string $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
        'url',
        'version',
        'size',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
