<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;

class gate_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página de gates disponíveis.
     *
     * @return mixed
     */
    public function __invoke()
    {
        $gates = config("gate.gates");

        return $this->view("gates.index", compact('gates'))->title(config('app.server.name') . ' | ' . 'Redes Sociais');
    }
}
