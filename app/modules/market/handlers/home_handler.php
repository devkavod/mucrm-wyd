<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 *
 * @package    App\market
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\modules\market\handlers;

use MUCRM\http\handler;
use MUCRM\modules\market\models\market_item;
use MUCRM\shared\services\vault\item_presenter;

class home_handler extends handler
{
    /**
     * Itens recentes à venda para o slide da home.
     */
    public function items()
    {
        if (!config('app.plugins.market_items.active')) {
            return collect();
        }

        $items = market_item::query()
            ->with('proto')
            ->desc('created_at')
            ->limit(4)
            ->get();

        item_presenter::hydrate($items);

        return compact('items');
    }
}
