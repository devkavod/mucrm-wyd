<?php
/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 *
 * @package    App\market\character
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 *
 * ============================================================================
 */

namespace MUCRM\modules\market\handlers\character;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\market\models\market_character;

/**
 * Class WebController
 * Gerencia a listagem pública do mercado e o processo de compra dos personagens.
 */
class web_handler extends handler
{
    protected string $layout = "_layouts.app";
    protected array $coin;

    public function __construct()
    {
        if (!config('app.plugins.market_character.active')) {
            res()->back('home');
        }

        $coins      = config('user.coins');
        $this->coin = $coins[config('app.plugins.market_character.coin')];
    }

    /**
     * Exibe a listagem pública de personagens à venda com filtros de busca e ordenação
     *
     * @param request $req
     * @param responder $res
     */
    public function index(request $req, responder $res)
    {
        $search = $req->input('search', null);
        $order  = $req->input('order', 'price_asc');

        $query = market_character::query()->with('character');

        if ($search) {
            $query->where('character_name', 'like', "%{$search}%");
        }

        if ($order == 'price_asc') {
            $query->order_by("price", "asc");
        } elseif ($order == 'price_desc') {
            $query->order_by("price", "desc");
        }

        $characters = $query->paginate(12);
        $coin       = $this->coin;

        return $this->view('Market.character.index', compact('characters', 'coin'))
            ->title('Mercado de Personagens');
    }

    /**
     * Processa a compra do personagem utilizando travas de segurança pessimista (lockForUpdate)
     *
     * @param request $req
     * @param responder $res
     */
    public function buy(request $req, responder $res)
    {
        $adId = $req->to('id');

        try {
            \DB::transaction(function () use ($adId) {

                // Bloqueia o anúncio para evitar concorrência ou compras simultâneas do mesmo char
                $ad = market_character::query()->with('character')->where('id', $adId)->lock_for_update()->first();

                if (!$ad || !$ad->character) {
                    throw new \Exception('Este anúncio não foi encontrado ou já foi finalizado.');
                }

                $user = auth();

                if ($ad->username === $user->memb___id) {
                    throw new \Exception('Você não pode comprar um personagem que pertence a você mesmo!');
                }

                if ($user->account_is_connected()) {
                    throw new \Exception('Você precisa deslogar sua conta no jogo para continuar!');
                }

                $user->load('account_character');
                $gameIDC = $this->getGameIDCEmpty($user->account_character);

                if (!$gameIDC) {
                    throw new \Exception('Sua conta está lotada! Você precisa ter pelo menos um slot de personagem vazio para comprar.');
                }

                $coin = $this->coin;

                // Executa o softLock no saldo do comprador dependendo da tabela configurada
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
                    (int) config('app.plugins.market_character.coin'),
                    (int) $ad->price,
                    (int) $userCoin->{$coin['column']}
                );

                // Busca o vendedor
                $seller = user::with('account_character')->where('memb___id', $ad->username)->first();

                if (!$seller) {
                    throw new \Exception('Personagem não encontrado');
                }

                // Executa o softLock no saldo do vendedor (cria o registro no CashShop se não existir)
                if ($coin['table'] === 'CashShopData') {
                    $sellerCoin = $seller->cash_shop_data()->lock_for_update()->first()
                        ?: $seller->cash_shop_data()->create(['AccountID' => $seller->memb___id]);
                } elseif ($coin['table'] === 'PcPointData') {
                    $sellerCoin = $seller->pc_point_data()->lock_for_update()->first()
                        ?: $seller->pc_point_data()->create(['AccountID' => $seller->memb___id]);
                } else {
                    $sellerCoin = user::where('memb___id', $seller->memb___id)->lock_for_update()->first();
                }

                // Deduz os valores do comprador e bonifica o vendedor
                $userCoin->{$coin['column']} -= $ad->price;
                $userCoin->save();

                // Deduz a taxa percentual configurada e força o saldo final como número inteiro puro
                $discountPercentage = config('app.plugins.market_character.discount_percentage', 0);

                $finalSellerReceive = $ad->price - ($ad->price * ($discountPercentage / 100));
                $sellerCoin->{$coin['column']} += (int) $finalSellerReceive;
                $sellerCoin->save();

                $character = $ad->character;

                $this->clearGameIDCSlot($seller->account_character, $character->Name);

                // Altera a propriedade do personagem na DB do jogo e libera o acesso (CtlCode 0)
                $character->AccountID = $user->memb___id;
                $character->CtlCode   = 0;
                $character->save();

                // Vincula o nome do personagem no slot livre encontrado da conta do comprador
                $accountCharacter = $user->account_character;

                if ($accountCharacter) {
                    $accountCharacter->$gameIDC = $character->Name;
                    $accountCharacter->save();
                }

                // Finaliza removendo o anúncio do mercado público
                $ad->delete();

                return true;
            });

            return $res->success('Personagem comprado com sucesso! Ele já está disponível na sua conta.')->back();

        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }

    /**
     * Varre os slots de personagens da conta para encontrar um espaço vazio (GameID1 a GameID5)
     */
    private function getGameIDCEmpty(mixed $accountCharacter)
    {
        if (!$accountCharacter) {
            return 'GameID1';
        }

        $slots = ['GameID1', 'GameID2', 'GameID3', 'GameID4', 'GameID5'];

        foreach ($slots as $slot) {
            if (empty(trim($accountCharacter->$slot))) {
                return $slot;
            }
        }

        return false;
    }

    /**
 * Varre os slots de personagens da conta para encontrar e limpar o slot do personagem vendido
 */
    private function clearGameIDCSlot(mixed $accountCharacter, string $charName): void
    {
        if (!$accountCharacter) {
            return;
        }

        $slots = ['GameID1', 'GameID2', 'GameID3', 'GameID4', 'GameID5'];

        foreach ($slots as $slot) {
            if (trim($accountCharacter->$slot) === $charName) {
                $accountCharacter->$slot = null; // ou '' se sua DB não aceitar nulo
                $accountCharacter->save();

                break;
            }
        }
    }
}
