<?php

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;

/** Loja 1: donatestore1. As outras duas lojas só trocam o nome da tabela. */
class donate_shop extends schema
{
    protected string $table = 'donatestore1';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = ['nome', 'index', 'value', 'estoque', 'store'];
}
