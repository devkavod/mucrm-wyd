<?php

namespace MUCRM\modules\shop\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\shop_combo_category;
use MUCRM\shared\services\vault\{item_hex_service, vault_service};

class combo_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping_combo')) {
            res()->error('Plugin desativado')->back('home');
        }
    }

    public function category(request $req, responder $res)
    {
        $category = shop_combo_category::with([
            'sub_categories' => function ($q) {
                $q->where('active', 1);
                $q->order_by('order_view', 'asc');
            },
        ])->where('slug', $req->category)->first();

        if (!$category) {
            return $res->to("shoppings");
        }

        return $this->view('Shop.combo_categories', [
            'category' => $category,
        ])->title($category->name);
    }

    public function subcategory(request $req, responder $res)
    {
        $category = shop_combo_category::with([
            'sub_categories' => function ($q) {
                $q->where('active', 1);
                $q->order_by('order_view', 'asc');
            },
        ])->where('slug', $req->category)
            ->where('active', 1)
            ->first();

        if (!$category) {
            return $res->to("shoppings");
        }

        $subCategory = $category->sub_categories()
            ->where('slug', $req->subcategory)
            ->where('active', 1)
            ->first();

        if (!$subCategory) {
            return $res->to("shoppings");
        }

        $coin = config('user.coins')[$category->coin_discount];

        $packages = $subCategory->packages()->with('items.proto')->where('active', true);

        if ($req->has('search')) {
            $packages->where('name', 'LIKE', '%' . $req->search . '%');
        }

        if ($req->has('order')) {
            $order = $req->input('order');

            if (in_array($order, ['price_asc', 'price_desc'])) {
                $direction = $order === 'price_asc' ? 'asc' : 'desc';
                $packages->order_by('price', $direction);
            }
        } else {
            $packages->order_by('price', 'asc');
        }

        $packages = $packages->paginate(12);

        return $this->view('Shop.combo_items', [
            'category'    => $category,
            'subCategory' => $subCategory,
            'items'       => $packages,
            'coin'        => $coin,
        ])->title($subCategory->name);
    }

    public function buy(request $req, responder $res)
    {
        $rasLimitKey = "buy-limit:" . auth()->memb___id . ':' . $req->ip();
        $rateLimiter = new rate_limiter();

        if ($rateLimiter->too_many_attempts($rasLimitKey, 1)) {
            $segundos = $rateLimiter->available_in($rasLimitKey);
            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . ' ' . 'minutos' : $segundos . ' ' . 'segundos';

            return $res->error('Aguarde ' . $tempoMsg . ' para comprar novamente.')->back();
        }

        if (!auth::check()) {
            return $res->error('Faça login para comprar')->to("shoppings");
        }

        $data = $this->get_validated_item($req);

        if (!$data) {
            return $res->error('Item inválido.')->back();
        }

        $package  = $data->item;
        $category = $data->category;

        if ($package->active == 0) {
            return $res->error('Este item não está mais disponível para compra.')->back();
        }

        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para continuar!')->back();
        }

        $coin      = $data->coin;
        $coinIndex = (int) $category->coin_discount;
        $account   = auth();

        try {
            $response = \DB::transaction(function () use ($package, $coin, $coinIndex, $account) {

                if ($coin["table"] == "CashShopData") {
                    $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
                } elseif ($coin["table"] == "PcPointData") {
                    $moneyModel = $account->pc_point_data()->lock_for_update()->first();
                } else {
                    $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
                }

                if (!$moneyModel) {
                    throw new \Exception('Você não possuí ' . $package->price . ' ' . $coin['name'] . '!');
                }

                \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                    $account,
                    $coinIndex,
                    (int) $package->price,
                    (int) $moneyModel->{$coin['column']}
                );

                $baseValidate = [
                    "level"     => $package->level,
                    "luck"      => $package->luck,
                    "skill"     => $package->skill,
                    "aditional" => $package->aditional,
                    "item_380"  => $package->item_380_active,
                    "socket_1"  => $package->socket_1,
                    "socket_2"  => $package->socket_2,
                    "socket_3"  => $package->socket_3,
                    "socket_4"  => $package->socket_4,
                    "socket_5"  => $package->socket_5,
                    "harmony"   => $package->harmony_opt,
                    "ancient_1" => $package->ancient_opt == 1 ? 1 : 0,
                    "ancient_2" => $package->ancient_opt == 2 ? 1 : 0,
                ];

                $vaultService = new vault_service();
                $vaultService->initialize($account->memb___id);

                foreach ($package->items as $comboItem) {
                    $currentItemValidate = array_merge($baseValidate, [
                        "excellent_1" => $comboItem->excellent >= 3 ? 1 : 0,
                        "excellent_2" => $comboItem->excellent >= 3 ? 1 : 0,
                        "excellent_3" => $comboItem->excellent >= 3 ? 1 : 0,
                        "excellent_4" => $comboItem->excellent >= 5 ? 1 : 0,
                        "excellent_5" => $comboItem->excellent >= 5 ? 1 : 0,
                        "excellent_6" => $comboItem->excellent == 6 ? 1 : 0,
                    ]);

                    for ($i = 0; $i < $comboItem->quantity; $i++) {
                        $itemData = (object) array_merge($comboItem->proto->to_array(), $comboItem->to_array(), $currentItemValidate);

                        $getHexa = (new item_hex_service())->generate($itemData, $currentItemValidate);

                        # Apenas simula e adiciona na matriz dentro da memória
                        $added = $vaultService->add_item($getHexa, $itemData->x, $itemData->y);

                        if (!$added) {
                            throw new \Exception('Não foi possível finalizar a compra. Verifique seu baú.');
                        }
                    }
                }

                $vaultService->save();

                $column                = $coin['column'];
                $moneyModel->{$column} = (int) $moneyModel->{$column} - (int) $package->price;
                $moneyModel->save();

                return true;
            });
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }

        $rateLimiter->hit($rasLimitKey);

        if ($response) {
            return $res->success('Parabéns você comprou ' . $package->name . ' +' . $package->level)->back();
        }

        return $res->error('Não foi possível finalizar a compra. Verifique seu baú.')->back();
    }

    private function get_validated_item(request $req)
    {
        $category = shop_combo_category::where('slug', $req->category)
            ->where('active', 1)
            ->first();

        if (!$category) {
            return null;
        }

        $subCategory = $category->sub_categories()
            ->where('slug', $req->subcategory)
            ->where('active', 1)
            ->first();

        if (!$subCategory) {
            return null;
        }

        $item = $subCategory->packages()->with('items.proto')->find($req->item);

        if (!$item) {
            return null;
        }

        return (object) [
            'category'    => $category,
            'subCategory' => $subCategory,
            'item'        => $item,
            'coin'        => config('user.coins')[$category->coin_discount],
        ];
    }
}
