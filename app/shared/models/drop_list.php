<?php

namespace MUCRM\shared\models;

use MUCRM\engine\database\schema;

/** Tabela droplist. A chave da linha se chama index. */
class drop_list extends schema
{
    protected string $table = 'droplist';

    protected string $primaryKey = 'index';

    protected bool $timestamps = false;

    /** Índices de item que o monstro dropa (ignora slot vazio). */
    public function itens(): array
    {
        $itens = [];

        for ($slot = 0; $slot < 64; $slot++) {
            $item = (int) ($this->attributes['slot' . $slot] ?? 0);

            if ($item > 0) {
                $itens[$item] = $item;
            }
        }

        return array_values($itens);
    }
}
