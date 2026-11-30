<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 *
 * @package    App\market\item
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\modules\market\handlers\item;

use MUCRM\engine\support\{log, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\market\models\market_item;
use MUCRM\shared\services\vault\{item_presenter, vault_service};
use MUCRM\shared\services\vault\tooltip\item_tooltip_html_renderer;

class web_handler extends handler
{
    protected string $layout = '_layouts.app';

    protected array $coin;

    public function __construct()
    {
        if (!config('app.plugins.market_items.active')) {
            res()->back('home');
        }

        $coins      = config('user.coins');
        $this->coin = $coins[config('app.plugins.market_items.coin')];
    }

    public function index(request $req, responder $res)
    {
        $search  = $req->input('search', null);
        $order   = $req->input('order', 'price_asc');
        $section = $req->input('section', null);

        $query = market_item::query()->with('proto');

        if ($search) {
            $query->where_has('proto', function ($query) use ($search) {
                $query->where('name', 'like', "%$search%");
            });
        }

        if ($section !== null && $section !== '') {
            $query->where_has('proto', function ($query) use ($section) {
                $query->where('section', (int) $section);
            });

        }

        if ($order == 'price_asc') {
            $query->order_by('price', 'asc');
        } elseif ($order == 'price_desc') {
            $query->order_by('price', 'desc');
        } else {
            $query->order_by('created_at', 'desc');
        }

        $items = $query->paginate(16);
        $coin  = $this->coin;

        item_presenter::hydrate($items);

        $categories = config('webshop.categories_items') ?? [];

        return $this->view('Market.item.index', compact('items', 'coin', 'categories'))
            ->title('Mercado de Itens');
    }

    /**
     * Carrega o tooltip sob demanda. Os arquivos TXT só são lidos no primeiro hover.
     *
     * @param request $req
     * @param responder $res
     */
    public function tooltip(request $req, responder $res): void
    {
        $ad = market_item::query()
            ->with('proto')
            ->where('id', $req->to('id'))
            ->first();

        if (!$ad || !$ad->proto) {
            $res->json(['html' => ''], 404);
        }

        // Tooltip não grava sessão — libera lock pra não enfileirar outros requests.
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $described = item_presenter::describe($ad->item_hex, $ad->proto, true);

        $res->json([
            'html' => item_tooltip_html_renderer::render(
                $described['tooltip'],
                (bool) ($described['details']['is_excellent'] ?? false)
            ),
        ]);
    }

    public function buy(request $req, responder $res)
    {
        $adId = $req->to('id');

        try {
            \DB::transaction(function () use ($adId) {
                $ad = market_item::query()->with('proto')->where('id', $adId)->lock_for_update()->first();

                if (!$ad) {
                    throw new \Exception('Este anúncio não foi encontrado ou já foi finalizado.');
                }

                if (!$ad->proto) {
                    throw new \Exception('Este anúncio está com o item inválido no shopping. Contate o suporte.');
                }

                $user = auth();

                if ($ad->username === $user->memb___id) {
                    throw new \Exception('Você não pode comprar um item que pertence a você mesmo!');
                }

                if ($user->account_is_connected()) {
                    throw new \Exception('Sua conta está ONLINE no jogo (ConnectStat=1). Feche o cliente completamente e só então compre — senão o item não entra no baú do jogo.');
                }

                $coin = $this->coin;

                if ($coin['table'] === 'CashShopData') {
                    $userCoin = $user->cash_shop_data()->lock_for_update()->first();
                } elseif ($coin['table'] === 'PcPointData') {
                    $userCoin = $user->pc_point_data()->lock_for_update()->first();
                } else {
                    $userCoin = get_class($user)::where('memb___id', $user->memb___id)->lock_for_update()->first();
                }

                if (!$userCoin) {
                    throw new \Exception('Você não possui saldo suficiente para realizar esta compra.');
                }

                \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                    $user,
                    (int) config('app.plugins.market_items.coin'),
                    (int) $ad->price,
                    (int) ($userCoin->{$coin['column']} ?? 0)
                );

                $seller = user::where('memb___id', $ad->username)->first();

                if (!$seller) {
                    throw new \Exception('Vendedor não encontrado.');
                }

                if ($coin['table'] === 'CashShopData') {
                    $sellerCoin = $seller->cash_shop_data()->lock_for_update()->first()
                        ?: $seller->cash_shop_data()->create(['AccountID' => $seller->memb___id]);
                } elseif ($coin['table'] === 'PcPointData') {
                    $sellerCoin = $seller->pc_point_data()->lock_for_update()->first()
                        ?: $seller->pc_point_data()->create(['AccountID' => $seller->memb___id]);
                } else {
                    $sellerCoin = user::where('memb___id', $seller->memb___id)->lock_for_update()->first();
                }

                $buyerVault = new vault_service($user->memb___id);
                $buyerVault->lock_warehouse();
                $buyerVault->initialize($user->memb___id);

                if ($user->account_is_connected()) {
                    throw new \Exception('Conta logou durante a compra. Operação cancelada.');
                }

                $itemHex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', (string) $ad->item_hex) ?? '');

                if ($itemHex === '' || !in_array(strlen($itemHex), [20, 32], true)) {
                    throw new \Exception('Hex do item no anúncio está corrompido.');
                }

                $itemHex = $this->with_fresh_item_serial($itemHex);

                $size_from_hex = $buyerVault->find_shop_item_by_vault_hex($itemHex);
                $width       = max(1, (int) ($size_from_hex->x ?? $ad->proto->x ?? 1));
                $height      = max(1, (int) ($size_from_hex->y ?? $ad->proto->y ?? 1));

                if (!$buyerVault->add_item($itemHex, $width, $height)) {
                    throw new \Exception('Não foi possível finalizar a compra. Verifique se há espaço no seu baú.');
                }

                $buyerVault->save();

                if (!$buyerVault->has_item_hex($itemHex)) {
                    throw new \Exception('Item não confirmado no baú do comprador. Compra cancelada por segurança.');
                }

                $userCoin->{$coin['column']} = (int) $userCoin->{$coin['column']} - (int) $ad->price;
                $userCoin->save();

                $discountPercentage = config('app.plugins.market_items.discount_percentage', 0);
                $finalSellerReceive = $ad->price - ($ad->price * ($discountPercentage / 100));
                $sellerCoin->{$coin['column']} = (int) ($sellerCoin->{$coin['column']} ?? 0) + (int) $finalSellerReceive;
                $sellerCoin->save();

                $ad->delete();

                return true;
            });

            return $res->success('Item comprado com sucesso! Ele já está no seu baú.')->back();
        } catch (\Throwable $e) {
            log::error('Market item buy falhou', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return $res->warning($e->getMessage())->back();
        }
    }

    /**
     * Troca os 4 bytes de serial do hex (chars 6..13) por um serial novo.
     * O shopping já faz isso ao gerar o item; o market precisa na entrega.
     * Funciona em hex 20 (97D/99i antigo) e 32 (db_version >= 2).
     */
    private function with_fresh_item_serial(string $itemHex): string
    {
        $itemHex = strtoupper($itemHex);

        if (!in_array(strlen($itemHex), [20, 32], true)) {
            return $itemHex;
        }

        $serial = strtoupper(str_pad(dechex(random_int(1, 0xFFFFFFFF)), 8, '0', STR_PAD_LEFT));

        return substr($itemHex, 0, 6) . $serial . substr($itemHex, 14);
    }
}
