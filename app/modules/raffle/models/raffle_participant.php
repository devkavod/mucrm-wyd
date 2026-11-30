<?php

namespace MUCRM\modules\raffle\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class raffle_participant extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_raffle_participants';

    protected string $primaryKey = 'id';

    /** Tabela só tem created_at (sem updated_at). */
    protected bool $timestamps = false;

    protected $fillable = [
        'raffle_id',
        'account',
        'character_name',
        'server_name',
        'created_at',
    ];

    public function raffle()
    {
        return $this->belongs_to(raffle::class, 'raffle_id', 'id');
    }
}
