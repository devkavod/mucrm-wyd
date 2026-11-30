<?php

namespace MUCRM\modules\donate\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\donate\models\{donation_promotion, donation_promotion_item};
use MUCRM\modules\donate\support\promotion_validator;

class donation_promotion_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    protected array $messages = [
        'min_amount.required'  => 'Informe o valor mínimo.',
        'min_amount.numeric'   => 'O valor mínimo deve ser numérico.',
        'max_amount.required'  => 'Informe o valor máximo.',
        'max_amount.numeric'   => 'O valor máximo deve ser numérico.',
        'multiplier.required'  => 'Informe o multiplicador.',
        'multiplier.numeric'   => 'O multiplicador deve ser numérico.',
        'active.required'      => 'Informe o status.',
        'active.boolean'       => 'Status inválido.',
    ];

    public function __invoke()
    {
        $promotions = donation_promotion::query()
            ->order_by('sort_order', 'ASC')
            ->order_by('min_amount', 'ASC')
            ->get();

        return $this->view('Donate.admin.promotions.index', [
            'promotions'       => $promotions,
            'promotionsActive' => (bool) config('user.donation.promotions_active', false),
        ])->title('Promoções de Doação');
    }

    public function create()
    {
        return $this->view('Donate.admin.promotions.create')->title('Nova Faixa de Promoção');
    }

    public function edit(donation_promotion $promotion)
    {
        $items = donation_promotion_item::query()
            ->with(['proto'])
            ->where('promotion_id', $promotion->id)
            ->order_by('sort_order', 'ASC')
            ->order_by('created_at', 'ASC')
            ->get();

        return $this->view('Donate.admin.promotions.edit', [
            'promotion' => $promotion,
            'items'     => $items,
            'shopItems' => promotion_item_handler::shop_items_payload(),
        ])->title('Editar Faixa de Promoção');
    }

    public function store(request $req, responder $res)
    {
        $data = $req->check([
            'min_amount' => 'required|numeric',
            'max_amount' => 'required|numeric',
            'multiplier' => 'required|numeric',
            'active'     => 'required|boolean',
            'sort_order' => 'nullable|integer',
        ], $this->messages);

        $min = round((float) $data['min_amount'], 2);
        $max = round((float) $data['max_amount'], 2);
        $mult = round((float) $data['multiplier'], 2);

        if ($error = promotion_validator::validate_range($min, $max, $mult)) {
            return $res->error($error)->back();
        }

        $promotion = donation_promotion::create([
            'min_amount' => $min,
            'max_amount' => $max,
            'multiplier' => $mult,
            'active'     => (int) (bool) $data['active'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return $res->success('Faixa cadastrada. Agora adicione os brindes do pacote.')
            ->to('admin.donate.promotions.edit', ['promotion' => $promotion->id]);
    }

    public function update(request $req, responder $res, donation_promotion $promotion)
    {
        $data = $req->check([
            'min_amount' => 'required|numeric',
            'max_amount' => 'required|numeric',
            'multiplier' => 'required|numeric',
            'active'     => 'required|boolean',
            'sort_order' => 'nullable|integer',
        ], $this->messages);

        $min = round((float) $data['min_amount'], 2);
        $max = round((float) $data['max_amount'], 2);
        $mult = round((float) $data['multiplier'], 2);

        if ($error = promotion_validator::validate_range($min, $max, $mult, $promotion->id)) {
            return $res->error($error)->back();
        }

        $promotion->update([
            'min_amount' => $min,
            'max_amount' => $max,
            'multiplier' => $mult,
            'active'     => (int) (bool) $data['active'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return $res->success('Faixa de promoção atualizada.')->to('admin.donate.promotions');
    }

    public function delete(responder $res, donation_promotion $promotion)
    {
        donation_promotion_item::query()
            ->where('promotion_id', $promotion->id)
            ->delete();

        $promotion->delete();

        return $res->success('Faixa removida com sucesso.')->back();
    }

    public function toggle(responder $res, donation_promotion $promotion)
    {
        $promotion->active = !$promotion->active;
        $promotion->save();

        return $res->success('Status da faixa atualizado.')->back();
    }

    public function toggle_global(responder $res)
    {
        $active = (bool) config('user.donation.promotions_active', false);
        config_write::set('user.donation.promotions_active', !$active);

        return $res->success(
            !$active ? 'Promoções de doação ativadas globalmente.' : 'Promoções de doação desativadas globalmente.'
        )->back();
    }
}
