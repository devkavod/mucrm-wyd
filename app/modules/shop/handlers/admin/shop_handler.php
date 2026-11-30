<?php

namespace MUCRM\modules\shop\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, str};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\shop_category;
use MUCRM\shared\services\vault\item_txt_service;

class shop_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function index(request $req, responder $res)
    {
        $shoppings = shop_category::query()->with_count('sub_categories')->paginate(12);

        return $this->view('Shop.admin.index', compact('shoppings'))->title('Categorias');
    }

    public function create()
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('admin.shoppings');
        }

        $coins = config('user.coins');

        return $this->view('Shop.admin.create', compact('coins'))->title('Nova Loja');
    }

    protected function messages(): array
    {
        return [
            'name.required'           => 'O nome é obrigatório',
            'name.string'             => 'O nome deve ser uma string',
            'name.min'                => 'O nome deve ter no mínimo 3 caracteres',
            'name.max'                => 'O nome deve ter no máximo 30 caracteres',
            'name.unique'             => 'O nome já existe',
            'description.required'    => 'A descrição é obrigatória',
            'description.string'      => 'A descrição deve ser uma string',
            'description.min'         => 'A descrição deve ter no mínimo 3 caracteres',
            'description.max'         => 'A descrição deve ter no máximo 100 caracteres',
            'coin_discount.required'  => 'A moeda de desconto é obrigatória',
            'coin_discount.integer'   => 'A moeda de desconto deve ser um inteiro',
            'repeat_socket.required'  => 'O repeat socket precisa ter um status',
            'repeat_socket.boolean'   => 'O repeat socket deve ser um booleano',
            'socket_active.required'  => 'O socket precisa ter um status',
            'socket_active.boolean'   => 'O socket deve ser um booleano',
            'use_380_active.required' => 'O use 380 precisa ter um status',
            'use_380_active.boolean'  => 'O use 380 deve ser um booleano',
            'ancient_active.required' => 'O ancient precisa ter um status',
            'ancient_active.boolean'  => 'O ancient deve ser um booleano',
            'ancient_mode.required'   => 'O ancient mode é obrigatório',
            'ancient_mode.in'         => 'O ancient mode deve ser 0, 1 ou 2',
            'harmony_active.required' => 'O harmony precisa ter um status',
            'harmony_active.boolean'  => 'O harmony deve ser um booleano',
        ];
    }

    public function store(request $req, responder $res)
    {
        $validate = $req->check($this->categoryRules(), $this->messages());
        $validate = $this->applyDisabledSockets($validate);

        $validate['slug'] = str::slugfy($validate['name']);

        shop_category::create($validate);

        return $res->success('Loja adicionada com sucesso')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, shop_category $shopping)
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('admin.shoppings');
        }

        $coins = config('user.coins');

        return $this->view('Shop.admin.edit', compact('shopping', 'coins'))->title('Editar Loja ' . $shopping->name);
    }

    public function update(request $req, responder $res, shop_category $shopping)
    {
        $validate = $req->check($this->categoryRules($shopping->id), $this->messages());
        $validate = $this->applyDisabledSockets($validate);

        $validate['slug'] = str::slugfy($validate['name']);

        $shopping->update($validate);

        return $res->success('Loja atualizada com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_category $shopping)
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('admin.shoppings');
        }

        $shopping->sub_categories()->drop('items');
        $shopping->delete();

        return $res->success('Loja removida com sucesso')->back();
    }

    private function categoryRules($ignoreId = null): array
    {
        $nameUnique = $ignoreId
            ? 'required|string|min:3|max:30|unique:mucrm_shop_categories,name,' . $ignoreId
            : 'required|string|min:3|max:30|unique:mucrm_shop_categories,name';

        $rules = [
            'name'           => $nameUnique,
            'description'    => 'required|string|min:3|max:100',
            'coin_discount'  => 'required|integer',
            'use_380_active' => 'required|boolean',
            'harmony_active' => 'required|boolean',
            'ancient_active' => 'required|boolean',
            'ancient_mode'   => 'required|in:0,1,2',
        ];

        if ((bool) config('webshop.sockets_enabled', false)) {
            $rules['repeat_socket'] = 'required|boolean';
            $rules['socket_active'] = 'required|boolean';
        }

        return $rules;
    }

    private function applyDisabledSockets(array $validate): array
    {
        if (!(bool) config('webshop.sockets_enabled', false)) {
            $validate['socket_active'] = 0;
            $validate['repeat_socket'] = 0;
        }

        return $validate;
    }

    public function toggle_active(request $req, responder $res, shop_category $shopping)
    {
        $shopping->update([
            'active' => !$shopping->active,
        ]);

        return $res->success('Loja atualizada com sucesso')->back();
    }

    public function itemTxT(request $req, responder $res)
    {
        if (!$req->has_file('item_txt')) {
            return $res->error('Por favor, selecione o arquivo item.txt.')->back();
        }

        $file = $req->file('item_txt');

        $path = $file->get_real_path();

        $import = (new item_txt_service())->import($path);

        if ($import['status'] == false) {
            return $res->error($import['message'])->back();
        }

        return $res->success('Foram importados ' . $import['imported_count'] . ' novos itens com sucesso!')->back();
    }

    public function update_sockets(request $req, responder $res)
    {
        $validate = $req->check([
            'sockets_enabled' => 'required|in:0,1',
        ]);

        config_write::set_many([
            'webshop.sockets_enabled' => ($validate['sockets_enabled'] === '1'),
        ]);

        return $res->success('Configuração de socket atualizada com sucesso.')->back('admin.shoppings');
    }
}
