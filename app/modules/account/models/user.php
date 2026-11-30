<?php

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\relations\collection;

/** WYD table: accounts */
class user extends schema
{
    protected string $table = 'accounts';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $hidden = ['password'];

    protected $fillable = [
        'user_id',
        'username',
        'password',
        'created_at',
        'donate',
        'online',
        'numerica',
        'divina',
        'pix',
        'rubis',
        'Recompensa_Atual',
        'Recompensa_Segunda',
        'Recompensa_Terca',
        'Recompensa_Quarta',
        'Recompensa_Quinta',
        'Recompensa_Sexta',
        'Recompensa_Sabado',
        'Recompensa_Domingo',
        'Quest_Diaria',
        'ProgressoQuest',
    ];

    public function characters(): mixed
    {
        return $this->has_many(character::class, 'account_id', 'id');
    }

    public function active_characters(): collection|array
    {
        try {
            $rows = $this->characters()
                ->where('nick', '!=', '')
                ->order_by('level', 'DESC')
                ->get();

            return method_exists($rows, 'get_items') ? $rows->get_items() : (array) $rows;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
