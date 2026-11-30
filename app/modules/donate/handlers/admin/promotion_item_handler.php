<?php

namespace MUCRM\modules\donate\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\donate\models\{donation_promotion, donation_promotion_item};
use MUCRM\modules\shop\models\shop_item;

class promotion_item_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function store(request $req, responder $res, donation_promotion $promotion)
    {
        $data = $this->validateItem($req);

        donation_promotion_item::create(array_merge($this->mapItemData($data), [
            'promotion_id' => $promotion->id,
        ]));

        return $res->success('Brinde adicionado à faixa.')->back();
    }

    public function delete(responder $res, donation_promotion $promotion, donation_promotion_item $item)
    {
        if ((string) $item->promotion_id !== (string) $promotion->id) {
            return $res->error('Item inválido para esta faixa.')->back();
        }

        $item->delete();

        return $res->success('Brinde removido.')->back();
    }

    public static function shop_items_payload(): array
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

        return $shopItems;
    }

    protected function validateItem(request $req): array
    {
        return $req->check([
            'item_proto_id'    => 'required|integer|exists:mucrm_shop_items,id',
            'quantity'         => 'required|integer|min:1|max:99',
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
            'item_sort_order'  => 'nullable|integer|min:0',
        ], [
            'item_proto_id.required' => 'Selecione um item do shopping.',
            'item_proto_id.exists'   => 'Item inválido.',
            'quantity.required'      => 'Informe a quantidade.',
            'quantity.min'           => 'Quantidade mínima é 1.',
            'quantity.max'           => 'Quantidade máxima é 99.',
            'item_excellent.in'      => 'Excelente inválido (use 0, 3, 5 ou 6).',
        ]);
    }

    protected function mapItemData(array $data): array
    {
        return [
            'item_proto_id'    => (int) $data['item_proto_id'],
            'quantity'         => max(1, (int) ($data['quantity'] ?? 1)),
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
            'sort_order'       => (int) ($data['item_sort_order'] ?? 0),
        ];
    }
}
