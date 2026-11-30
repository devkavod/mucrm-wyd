<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\handlers;

use MUCRM\http\handler;

class studio_handler extends handler
{
    /** Layout próprio em tela cheia (mesmo recurso usado por forum.layouts.portal). */
    protected string $layout = 'studio.layouts.app';

    /**
     * Exibe a página inicial do Studio.
     *
     * @return mixed
     */
    public function __invoke()
    {
        return $this->view('studio.index')->title('MUCRM Editor');
    }
}
