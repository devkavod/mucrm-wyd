<?php

namespace MUCRM\modules\guide\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class guide_redirect extends schema
{
    use has_uuids;

    public $timestamps = false;

    protected string $table = 'mucrm_guide_redirects';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'old_path',
        'new_path',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
