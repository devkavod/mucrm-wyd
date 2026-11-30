<?php

namespace MUCRM\modules\auction\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\auction\models\auction;
use MUCRM\modules\auction\models\auction_item;
use MUCRM\modules\shop\models\shop_item;

class item_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index(request $req, responder $res, auction $auction)
    {
        $auction->load(['items.proto']);

        return $this->view('Auction.admin.items.index', array_merge($this->formData(), [
            'auction' => $auction,
            'hasBids' => $auction->has_bids(),
        ]))->title('Itens do Leilão');
    }

    public function store(request $req, responder $res, auction $auction)
    {
        if ($auction->has_bids() && $auction->status !== auction::STATUS_DRAFT) {
            return $res->error('Não é possível adicionar itens após o início dos lances.')->back();
        }

        $data = $this->validateItem($req);

        auction_item::create(array_merge($this->mapItemData($data), [
            'auction_id' => $auction->id,
        ]));

        return $res->success('Item adicionado à premiação.')->back();
    }

    public function update(request $req, responder $res, auction $auction, auction_item $item)
    {
        if ((string) $item->auction_id !== (string) $auction->id) {
            return $res->error('Item inválido para este leilão.')->back();
        }

        if ($auction->has_bids() && $auction->status !== auction::STATUS_DRAFT) {
            return $res->error('Não é possível editar itens após o início dos lances.')->back();
        }

        $data = $this->validateItem($req);
        $item->update($this->mapItemData($data));

        return $res->success('Item atualizado.')->back();
    }

    public function delete(request $req, responder $res, auction $auction, auction_item $item)
    {
        if ((string) $item->auction_id !== (string) $auction->id) {
            return $res->error('Item inválido para este leilão.')->back();
        }

        if ($auction->has_bids() && $auction->status !== auction::STATUS_DRAFT) {
            return $res->error('Não é possível remover itens após o início dos lances.')->back();
        }

        $item->delete();

        return $res->success('Item removido.')->back();
    }

    protected function formData(): array
    {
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

        return compact('shopItems');
    }

    protected function validateItem(request $req): array
    {
        return $req->check([
            'item_proto_id'    => 'required|integer|exists:mucrm_shop_items,id',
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
            'sort_order'       => 'nullable|integer|min:0',
        ], [
            'item_proto_id.required' => 'Selecione um item do shopping.',
            'item_proto_id.exists'   => 'Item inválido.',
            'item_excellent.in'      => 'Excelente inválido (use 0, 3, 5 ou 6).',
        ]);
    }

    protected function mapItemData(array $data): array
    {
        return [
            'item_proto_id'    => (int) $data['item_proto_id'],
            'item_level'       => (int) ($data['item_level'] ?? 0),
            'item_luck'        => (int) ($data['item_luck'] ?? 0),
            'item_skill'       => (int) ($data['item_skill'] ?? 0),
            'item_aditional'   => (int) ($data['item_aditional'] ?? 0),
            'item_excellent'   => (int) ($data['item_excellent'] ?? 0),
            'item_380_active'  => (int) ($data['item_380_active'] ?? 0),
            'item_harmony_opt' => (int) ($data['item_harmony_opt'] ?? 0),
            'item_ancient_opt' => (int) ($data['item_ancient_opt'] ?? 0),
            'socket_1'         => (int) ($data['socket_1'] ?? 255),
            'socket_2'         => (int) ($data['socket_2'] ?? 255),
            'socket_3'         => (int) ($data['socket_3'] ?? 255),
            'socket_4'         => (int) ($data['socket_4'] ?? 255),
            'socket_5'         => (int) ($data['socket_5'] ?? 255),
            'sort_order'       => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
