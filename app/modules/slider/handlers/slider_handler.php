<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\slider\handlers;

use MUCRM\http\handler;
use MUCRM\modules\slider\models\slider;

class slider_handler extends handler
{
    /**
     * Retorna a lista de sliders ativos do tipo "slider".
     *
     * @return array|mixed
     */
    public static function sliders()
    {
        $sliders = slider::where('type', 'slider')->where('active', 1)->get();

        if (!$sliders) {
            return [];
        }

        return $sliders;
    }

    /**
     * Retorna a lista de sliders ativos do tipo "modal".
     *
     * @return array|mixed
     */
    public static function modals()
    {
        $modals = slider::where('type', 'modal')->where('active', 1)->get();

        if (!$modals) {
            return [];
        }

        return $modals;
    }
}
