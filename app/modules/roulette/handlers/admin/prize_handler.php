<?php

namespace MUCRM\modules\roulette\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\roulette\models\roulette_prize;
use MUCRM\modules\shop\models\shop_item;

class prize_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    protected array $messages = [
        'name.required'        => 'O nome do prêmio é obrigatório.',
        'type.required'        => 'O tipo do prêmio é obrigatório.',
        'type.in'              => 'Tipo inválido. Selecione Moeda, VIP, Item ou Troll.',
        'probability.required' => 'A probabilidade (peso) é obrigatória.',
        'probability.numeric'  => 'A probabilidade deve ser numérica.',
        'rarity.required'      => 'A raridade é obrigatória.',
        'rarity.in'            => 'Raridade inválida.',
        'item_proto_id.exists' => 'Item do shopping inválido.',
        'item_excellent.in'    => 'Excelente inválido (use 0, 3, 5 ou 6).',
    ];

    public function __invoke()
    {
        $prizes = roulette_prize::with('proto')
            ->order_by('sort_order', 'ASC')
            ->order_by('created_at', 'DESC')
            ->paginate(20);

        $totalWeight = (float) roulette_prize::where('active', 1)->get()->sum('probability');

        return $this->view("Roulette.admin.index", [
            'prizes'      => $prizes,
            'totalWeight' => $totalWeight,
        ])->title('Roleta da Sorte');
    }

    public function create()
    {
        return $this->view("Roulette.admin.create", $this->formData())->title('Criar Prêmio da Roleta');
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, roulette_prize $prize)
    {
        $prize->load('proto');

        return $this->view("Roulette.admin.edit", array_merge($this->formData(), [
            'prize' => $prize,
        ]))->title('Editar Prêmio da Roleta');
    }

    public function store(request $req, responder $res)
    {
        $validate = $this->validatePrize($req);

        if ($validate['type'] === 'item' && empty($validate['item_proto_id'])) {
            return $res->error('Selecione um item do shopping para prêmio do tipo Item.')->back();
        }

        $fileName = null;

        if ($validate['type'] !== 'item' && uploaded_file::has('image')) {
            $image    = uploaded_file::resolve('image');
            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp('platform/roulette', $fileName, 256, 256, 85);
        }

        roulette_prize::create(array_merge($this->mapPrizeData($validate), [
            'image' => $fileName,
        ]));

        return $res->success('Prêmio cadastrado com sucesso!')->back();
    }

    public function update(request $req, responder $res, roulette_prize $prize)
    {
        $validate = $this->validatePrize($req);

        if ($validate['type'] === 'item' && empty($validate['item_proto_id'])) {
            return $res->error('Selecione um item do shopping para prêmio do tipo Item.')->back();
        }

        if ($validate['type'] === 'item') {
            if (!empty($prize->image)) {
                uploaded_file::delete('platform/roulette/' . $prize->image);
            }
            $prize->image = null;
        } elseif (uploaded_file::has('image')) {
            $image = uploaded_file::resolve('image');

            if (!empty($prize->image)) {
                uploaded_file::delete('platform/roulette/' . $prize->image);
            }

            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp('platform/roulette', $fileName, 256, 256, 85);
            $prize->image = $fileName;
        }

        $prize->update(array_merge($this->mapPrizeData($validate), [
            'image' => $prize->image,
        ]));

        return $res->success('Prêmio atualizado com sucesso!')->back();
    }

    public function delete(request $req, responder $res, roulette_prize $prize)
    {
        if (!empty($prize->image)) {
            uploaded_file::delete('platform/roulette/' . $prize->image);
        }

        $prize->delete();

        return $res->success('Prêmio removido com sucesso!')->back();
    }

    public function toggle_active(request $req, responder $res, roulette_prize $prize)
    {
        $prize->update(['active' => !$prize->active]);

        return $res->success('Status alterado com sucesso!')->back();
    }

    public function toggle_activePlugin(request $req, responder $res)
    {
        $active = (bool) config('app.plugins.roulette.active');
        config_write::set('app.plugins.roulette.active', !$active);
        $message = !$active ? 'Plugin ativado com sucesso' : 'Plugin desativado com sucesso';

        return $res->success($message)->back();
    }

    public function settings(request $req, responder $res)
    {
        $req->check([
            'cost' => 'required|integer|min:0',
            'coin' => 'required|integer|min:0',
        ]);

        config_write::set_many([
            'app.plugins.roulette.cost' => (int) $req->input('cost'),
            'app.plugins.roulette.coin' => (int) $req->input('coin'),
        ]);

        return $res->success('Configurações da roleta atualizadas!')->back();
    }

    protected function formData(): array
    {
        $coinIds = array_column(config('user.coins') ?? [], 'name');
        $vipIds  = config('app.vip.types') ?? [];

        $shopItems = [];

        foreach (shop_item::order_by('section', 'ASC')->order_by('name', 'ASC')->get() as $item) {
            $shopItems[] = [
                'id'    => (int) $item->id,
                'label' => sprintf(
                    '[%s] %s (S%s / I%s)',
                    config('webshop.categories_items.' . $item->section, $item->section),
                    $item->name,
                    $item->section,
                    $item->id_item
                ),
                'image' => item_image($item->image),
            ];
        }

        return compact('coinIds', 'vipIds', 'shopItems');
    }

    protected function validatePrize(request $req): array
    {
        return $req->check([
            'name'             => 'required|string|max:150',
            'type'             => 'required|in:coin,vip,item,troll',
            'quantity'         => 'nullable|integer|min:0',
            'type_coin'        => 'nullable|integer|min:0',
            'type_vip'         => 'nullable|integer|min:0',
            'probability'      => 'required|numeric|min:0',
            'rarity'           => 'required|in:blue,purple,pink,red,gold',
            'sort_order'       => 'nullable|integer|min:0',
            'active'           => 'required|boolean',
            'item_proto_id'    => 'nullable|integer|exists:mucrm_shop_items,id',
            'item_level'       => 'nullable|integer|min:0|max:15',
            'item_luck'        => 'nullable|integer|in:0,1',
            'item_skill'       => 'nullable|integer|in:0,1',
            'item_aditional'   => 'nullable|integer|min:0',
            'item_excellent'   => 'nullable|integer|in:0,3,5,6',
            'item_380_active'  => 'nullable|integer|in:0,1',
            'item_harmony_opt' => 'nullable|integer|min:0',
            'item_ancient_opt' => 'nullable|integer|in:0,1,2',
            'socket_1'         => 'nullable|integer|min:0|max:255',
            'socket_2'         => 'nullable|integer|min:0|max:255',
            'socket_3'         => 'nullable|integer|min:0|max:255',
            'socket_4'         => 'nullable|integer|min:0|max:255',
            'socket_5'         => 'nullable|integer|min:0|max:255',
        ], $this->messages);
    }

    protected function mapPrizeData(array $validate): array
    {
        return [
            'name'             => $validate['name'],
            'type'             => $validate['type'],
            'quantity'         => $validate['quantity'] ?? 0,
            'type_coin'        => $validate['type_coin'] ?? 0,
            'type_vip'         => $validate['type_vip'] ?? 0,
            'probability'      => $validate['probability'],
            'rarity'           => $validate['rarity'],
            'sort_order'       => $validate['sort_order'] ?? 0,
            'active'           => $validate['active'],
            'item_proto_id'    => $validate['type'] === 'item' ? ($validate['item_proto_id'] ?? null) : null,
            'item_level'       => $validate['item_level'] ?? 0,
            'item_luck'        => $validate['item_luck'] ?? 0,
            'item_skill'       => $validate['item_skill'] ?? 0,
            'item_aditional'   => $validate['item_aditional'] ?? 0,
            'item_excellent'   => $validate['item_excellent'] ?? 0,
            'item_380_active'  => $validate['item_380_active'] ?? 0,
            'item_harmony_opt' => $validate['item_harmony_opt'] ?? 0,
            'item_ancient_opt' => $validate['item_ancient_opt'] ?? 0,
            'socket_1'         => $validate['socket_1'] ?? 255,
            'socket_2'         => $validate['socket_2'] ?? 255,
            'socket_3'         => $validate['socket_3'] ?? 255,
            'socket_4'         => $validate['socket_4'] ?? 255,
            'socket_5'         => $validate['socket_5'] ?? 255,
        ];
    }
}
