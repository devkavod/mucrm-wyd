<?php

namespace MUCRM\modules\exchange\handlers;

use MUCRM\http\handler;
use MUCRM\shared\services\vault\vault_service;

class jewel_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function index()
    {
        $vault = new vault_service();
        dd($vault->getVaultItems());

        return $this->view("Exchange.jewel-vault");
    }
}
