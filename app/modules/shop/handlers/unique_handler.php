<?php

namespace MUCRM\modules\shop\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\shop_category;
use MUCRM\shared\services\vault\data\shop_item_options;
use MUCRM\shared\services\vault\{item_hex_service, vault_service};

class unique_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('home');
        }
    }

    public function category(request $req, responder $res)
    {
        $category = shop_category::with([
            'sub_categories' => function ($q) {
                $q->where('active', 1);
                $q->order_by('order_view', 'asc');
            },
        ])->where('slug', $req->category)->first();

        if (!$category) {
            return $res->to("shoppings");
        }

        return $this->view('Shop.categories', [
            'category' => $category,
        ])->title($category->name);
    }

    public function subcategory(request $req, responder $res)
    {
        $category = shop_category::with([
            'sub_categories' => function ($q) {
                $q->where('active', 1);
                $q->order_by('order_view', 'asc');
            },
        ])->where('slug', $req->category)->where('active', 1)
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

        $items = $subCategory->items()
            ->with('proto')
            ->where('active', true);

        if ($req->has('search')) {
            $items->where_has('proto', function ($query) use ($req) {
                $query->where('name', 'LIKE', "%{$req->input('search')}%");
            });
        }

        if ($req->has('order')) {
            $order = $req->input('order');

            if (in_array($order, ['price_asc', 'price_desc'])) {
                $direction = $order === 'price_asc' ? 'asc' : 'desc';
                $items->order_by('price', $direction);
            }
        } else {
            $items->order_by('price', 'asc');
        }

        $items = $items->paginate(12);

        return $this->view('Shop.items', [
            'category'    => $category,
            'subCategory' => $subCategory,
            'items'       => $items,
            'coin'        => $coin,
        ])->title($subCategory->name);
    }

    public function show_item(request $req, responder $res)
    {
        $data = $this->get_validated_item($req);

        if (!$data) {
            return $res->to("shoppings");
        }

        if ($data->item->active == 0) {
            $res->error('Este item não está mais disponível para compra.')->back();
        }

        $itemName = $data->item->proto->name;

        return $this->view('Shop.show', [
            'category'    => $data->category,
            'subCategory' => $data->subCategory,
            'item'        => $data->item,
            'coin'        => $data->coin,
            'itemOptions' => shop_item_options::for($data->item->proto),
        ])->title($itemName, 'Detalhes do item ' . $itemName, item_image($data->item->proto->image));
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

        $validate = $req->check([
            'level'       => 'nullable|integer|between:0,15',
            'luck'        => 'nullable|boolean',
            'skill'       => 'nullable|boolean',
            'excellent_1' => 'nullable|boolean',
            'excellent_2' => 'nullable|boolean',
            'excellent_3' => 'nullable|boolean',
            'excellent_4' => 'nullable|boolean',
            'excellent_5' => 'nullable|boolean',
            'excellent_6' => 'nullable|boolean',
            'ancient_1'   => 'nullable|integer',
            'ancient_2'   => 'nullable|integer',
            'item_380'    => 'nullable|integer',
            'harmony'     => 'nullable|integer',
            'sockets'     => 'nullable|array',
            'sockets.*'   => 'nullable|integer|between:0,255',
        ], [
            'level.integer'     => 'O nível do item precisa ser um número inteiro.',
            'level.between'     => 'O nível deve estar entre :p0 e :p1.',
            'boolean'           => 'O campo :attribute deve ser Sim ou Não.',
            'sockets.array'     => 'O formato da lista de sockets é inválido.',
            'sockets.*.integer' => 'O socket :index deve ser preenchido com um número inteiro.',
            'sockets.*.between' => 'O socket :index deve ter um valor entre :p0 e :p1.',
            'integer'           => 'O valor informado para :attribute deve ser um número inteiro.',
        ]);

        $data = $this->get_validated_item($req);

        if (!$data) {
            return $res->error('Item inválido.')->back();
        }

        $item = $data->item;

        if ($item->active == 0) {
            return $res->error('Este item não está mais disponível para compra.')->back();
        }

        $category = $data->category;

        if ($data->subCategory->skill == 0) {
            $validate['skill'] = 0;
        }

        if ($data->subCategory->luck == 0) {
            $validate['luck'] = 0;
        }

        $this->validateAtributes($req, $res, $category, $validate, $item->proto);

        if ($data->subCategory->level < (int) ($validate['level'] ?? 0)) {
            return $res->error('Nível do item inválido, é permitido até +' . $data->subCategory->level . '.')->back();
        }

        $excellentCount = 0;

        foreach ($validate as $key => $value) {
            if (str_starts_with($key, 'excellent_') && $value == "1") {
                $excellentCount++;
            }
        }

        $maxExcellent = $data->subCategory->excellent_count;

        if ($excellentCount > $maxExcellent) {
            return $res->warning('Você excedeu o limite de ' . $maxExcellent . ' excelentes')->back();
        }

        $price_total = $this->calculate_final_price($item->price, $excellentCount, $data->subCategory, $validate);

        $coin = $data->coin;
        $coinIndex = (int) $data->category->coin_discount;

        $account = auth();
        $account->load('cash_shop_data', 'pc_point_data');

        try {
            \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                $account,
                $coinIndex,
                (int) $price_total,
                \MUCRM\shared\services\coins\coin_wallet_service::raw_balance($account, $coinIndex)
            );
        } catch (\Exception $e) {
            return $res->warning($e->getMessage())->back();
        }

        if (auth()->account_is_connected()) {
            return $res->warning('Você precisa deslogar sua conta no jogo para continuar!')->back();
        }

        try {
            $response = \DB::transaction(function () use ($coin, $coinIndex, $price_total, $account, $item, $validate) {

                $itemData = (object) array_merge($item->proto->to_array(), $item->to_array(), $item->subCategory->to_array());
                $getHexa  = (new item_hex_service())->generate($itemData, $validate);

                $vaultService = new vault_service();
                $vaultService->initialize($account->memb___id);

                if ($coin["table"] == "CashShopData") {
                    $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
                } elseif ($coin["table"] == "PcPointData") {
                    $moneyModel = $account->pc_point_data()->lock_for_update()->first();
                } else {
                    $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
                }

                if (!$moneyModel) {
                    throw new \Exception('Você não possuí ' . $price_total . ' ' . $coin['name'] . '!');
                }

                \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                    $account,
                    $coinIndex,
                    (int) $price_total,
                    (int) $moneyModel->{$coin['column']}
                );

                $vault = $vaultService->add_item($getHexa, $itemData->x, $itemData->y);

                if (!$vault) {
                    throw new \Exception('Não foi possível finalizar a compra. Verifique seu baú.');
                }

                $vaultService->save();

                $column                = $coin['column'];
                $moneyModel->{$column} = (int) $moneyModel->{$column} - (int) $price_total;
                $moneyModel->save();

                return true;
            });
        } catch (\Exception $e) {
            return $res->warning($e->getMessage())->back();
        }

        $rateLimiter->hit($rasLimitKey);

        if ($response) {
            return $res->success('Parabéns você comprou ' . $item->proto->name . ' +' . $validate['level'])->back();
        }

        return $res->error('Não foi possível finalizar a compra. Verifique seu baú.')->back();
    }

    private function get_validated_item(request $req)
    {
        $category = shop_category::where('slug', $req->category)
            ->with('sub_categories')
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

        $item = $subCategory->items()->with(['proto', 'subCategory'])->find($req->item);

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

    private function validateAtributes(request $req, responder $res, $category, &$validate, object $proto)
    {
        $itemOptions = shop_item_options::for($proto);

        if (($validate['item_380'] ?? 0) == 1) {
            if (!$category->use_380_active || !$itemOptions['can_380']) {
                return $res->warning('Este item não permite atributo 380.')->back();
            }
        }

        if (isset($validate['item_380']) && $validate['item_380'] != 1) {
            return $res->warning('Valor do atributo 380 está inválido.')->back();
        }

        $ancient1 = (int) ($validate['ancient_1'] ?? 0);
        $ancient2 = (int) ($validate['ancient_2'] ?? 0);

        if ($ancient1 > 0 || $ancient2 > 0) {
            if (!$category->ancient_active || !$itemOptions['can_ancient']) {
                return $res->warning('Este item não permite ancient.')->back();
            }

            if ($ancient1 > 1 || $ancient2 > 1) {
                return $res->warning('Valor do anciente está inválido.')->back();
            }

            if ($ancient1 > 0 && (int) ($itemOptions['ancient_tiers'][0] ?? 0) <= 0) {
                return $res->warning('Este item não possui ancient tier 1.')->back();
            }

            if ($ancient2 > 0 && (int) ($itemOptions['ancient_tiers'][1] ?? 0) <= 0) {
                return $res->warning('Este item não possui ancient tier 2.')->back();
            }
        }

        if (isset($validate['harmony']) && (int) $validate['harmony'] > 0) {
            if (!$category->harmony_active || !$itemOptions['can_harmony']) {
                return $res->warning('Este item não permite harmony.')->back();
            }

            $allowedHarmonys = array_column($itemOptions['harmony_options'], 'value');

            if (!in_array((int) $validate['harmony'], $allowedHarmonys, true)) {
                return $res->error('Você selecionou um harmony inválido para este item.')->back();
            }
        }

        if (!(bool) config('webshop.sockets_enabled', false)) {
            $validate['sockets'] = array_fill(0, 5, shop_item_options::SOCKET_EMPTY);
        } elseif (isset($validate['sockets']) && is_array($validate['sockets'])) {
            $chosenSeeds = array_values(array_filter(
                $validate['sockets'],
                static fn ($v) => (int) $v < 250
            ));

            if ($chosenSeeds !== []) {
                if (!$category->socket_active || !$itemOptions['can_socket']) {
                    return $res->warning('Este item não permite sockets.')->back();
                }

                if (count($chosenSeeds) > (int) $itemOptions['max_sockets']) {
                    return $res->warning(
                        'Este item permite no máximo ' . $itemOptions['max_sockets'] . ' socket(s).'
                    )->back();
                }

                if (!$category->repeat_socket && count($chosenSeeds) !== count(array_unique($chosenSeeds))) {
                    return $res->error('Não é permitido repetir a mesma Seed no mesmo item.')->back();
                }

                $allAllowed = [];

                foreach ($itemOptions['socket_seeds'] as $seeds) {
                    $allAllowed = array_merge($allAllowed, array_map('intval', array_keys($seeds)));
                }

                foreach ($chosenSeeds as $id) {
                    if (!in_array((int) $id, $allAllowed, true)) {
                        return $res->error('ID de Socket inválido detectado.')->back();
                    }
                }
            }

            // Hex do item sempre espera 5 slots; completa vazios com 255.
            $padded = array_fill(0, 5, 255);

            foreach (array_slice(array_values($validate['sockets']), 0, 5) as $i => $socket) {
                $padded[$i] = (int) $socket;
            }

            $validate['sockets'] = $padded;
        }
    }

    private function calculate_final_price(int $priceBase, $excellentCount, $subCategory, $validate)
    {
        $totalPrice = $priceBase;

        $taxExcellent = (int) ($subCategory->tax_excellent ?? 0);
        $totalPrice += ($excellentCount * $taxExcellent);

        if (isset($validate['luck']) && $validate['luck'] == "1") {
            $totalPrice += (int) ($subCategory->tax_luck ?? 0);
        }

        if (isset($validate['skill']) && $validate['skill'] == "1") {
            $totalPrice += (int) ($subCategory->tax_skill ?? 0);
        }

        if (isset($validate['level']) && (int) $validate['level'] > 0) {
            $totalPrice += ((int) $validate['level'] * (int) ($subCategory->tax_level ?? 0));
        }

        return $totalPrice;
    }
}
