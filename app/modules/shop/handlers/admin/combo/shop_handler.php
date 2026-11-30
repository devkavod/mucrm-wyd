<?php

namespace MUCRM\modules\shop\handlers\admin\combo;

use MUCRM\engine\support\{request, responder, str};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\shop_combo_category;

class shop_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping_combo')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    public function index(request $req, responder $res)
    {
        $shoppings = shop_combo_category::query()->with_count('sub_categories')->paginate(12);

        return $this->view('Shop.admin.combo.index', compact('shoppings'))->title('Categorias');
    }

    public function create()
    {
        $coins = config('user.coins');

        return $this->view('Shop.admin.combo.create', compact('coins'))->title('Nova Loja');
    }

    protected function messages(): array
    {
        return [
            'name.required'          => 'O nome é obrigatório',
            'name.string'            => 'O nome deve ser uma string',
            'name.min'               => 'O nome deve ter no mínimo 3 caracteres',
            'name.max'               => 'O nome deve ter no máximo 30 caracteres',
            'name.unique'            => 'O nome já existe',
            'description.required'   => 'A descrição é obrigatória',
            'description.string'     => 'A descrição deve ser uma string',
            'description.min'        => 'A descrição deve ter no mínimo 3 caracteres',
            'description.max'        => 'A descrição deve ter no máximo 100 caracteres',
            'coin_discount.required' => 'A moeda de desconto é obrigatória',
            'coin_discount.integer'  => 'A moeda de desconto deve ser um inteiro',
        ];
    }

    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'name'          => 'required|string|min:3|max:30|unique:mucrm_shop_combo_categories,name',
            'description'   => 'required|string|min:3|max:100',
            'coin_discount' => 'required|integer',
        ], $this->messages());

        $validate['slug'] = str::slugfy($validate['name']);

        shop_combo_category::create($validate);

        return $res->success('Loja adicionada com sucesso')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, shop_combo_category $shopping)
    {
        $coins = config('user.coins');

        return $this->view('Shop.admin.combo.edit', compact('shopping', 'coins'))->title('Editar Loja ' . $shopping->name);
    }

    public function update(request $req, responder $res, shop_combo_category $shopping)
    {
        $validate = $req->check([
            'name'          => 'required|string|min:3|max:30|unique:mucrm_shop_combo_categories,name,' . $shopping->id,
            'description'   => 'required|string|min:3|max:100',
            'coin_discount' => 'required|integer',
        ], $this->messages());

        $validate['slug'] = str::slugfy($validate['name']);

        $shopping->update($validate);

        return $res->success('Loja atualizada com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_combo_category $shopping)
    {
        $shopping->sub_categories()->drop('packages.items');
        $shopping->delete();

        return $res->success('Loja removida com sucesso')->back();
    }

    public function toggle_active(request $req, responder $res, shop_combo_category $shopping)
    {
        $shopping->update([
            'active' => !$shopping->active,
        ]);

        return $res->success('Loja atualizada com sucesso')->back();
    }
}
