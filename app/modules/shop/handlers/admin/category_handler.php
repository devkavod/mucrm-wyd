<?php

namespace MUCRM\modules\shop\handlers\admin;

use MUCRM\engine\support\{request, responder, str};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_category, shop_sub_category};

class category_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    public function index(shop_category $shopping)
    {
        $categories = $shopping->sub_categories()->with_count('items')->order_by('order_view', 'asc')->get();

        return $this->view('Shop.admin.categories.index', compact('categories', 'shopping'))->title('SubCategorias');
    }

    public function create(shop_category $shopping)
    {
        return $this->view('Shop.admin.categories.create', compact('shopping'))->title('Nova SubCategoria de ' . $shopping->name);
    }

    protected function messages(): array
    {
        return [
            'name.required'            => 'O nome é obrigatório',
            'name.string'              => 'O nome deve ser uma string',
            'name.min'                 => 'O nome deve ter no mínimo 3 caracteres',
            'name.max'                 => 'O nome deve ter no máximo 30 caracteres',
            'name.unique'              => 'O nome já existe',
            'level.required'           => 'O level é obrigatório',
            'level.in'                 => 'O level deve ser 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15',
            'luck.required'            => 'O luck é obrigatório',
            'luck.boolean'             => 'O luck deve ser true ou false',
            'skill.required'           => 'O skill é obrigatório',
            'skill.boolean'            => 'O skill deve ser true ou false',
            'aditional.required'       => 'O adicional é obrigatório',
            'aditional.in'             => 'O adicional deve ser 0 ou 28',
            'excellent_count.required' => 'O excellent_count é obrigatório',
            'excellent_count.in'       => 'O excellent_count deve ser 0, 1, 2, 3, 4, 5, 6',
            'tax_excellent.required'   => 'O tax_excellent é obrigatório',
            'tax_excellent.integer'    => 'O tax_excellent deve ser um inteiro',
            'tax_luck.required'        => 'O tax_luck é obrigatório',
            'tax_luck.integer'         => 'O tax_luck deve ser um inteiro',
            'tax_skill.required'       => 'O tax_skill é obrigatório',
            'tax_skill.integer'        => 'O tax_skill deve ser um inteiro',
        ];
    }

    public function store(request $req, responder $res, shop_category $shopCategory)
    {
        if (!config('app.plugins.shopping')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        $validate = $req->check([
            'name'            => 'required|string|min:3|max:30|unique:mucrm_shop_sub_categories,name,null,id,category_id,' . $shopCategory->id,
            'level'           => 'required|in:0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15',
            'luck'            => 'required|boolean',
            'skill'           => 'required|boolean',
            'aditional'       => 'required|in:0,16,28',
            'excellent_count' => 'required|in:0,1,2,3,4,5,6',
            'tax_excellent'   => 'required|integer',
            'tax_luck'        => 'required|integer',
            'tax_skill'       => 'required|integer',
            'tax_level'       => 'required|integer',
        ], $this->messages());

        $validate['slug']       = str::slugfy($validate['name']);
        $validate['order_view'] = $shopCategory->sub_categories()->order_by('order_view', 'desc')->first()->order_view ?? 0 + 1;

        $shopCategory->sub_categories()->create($validate);

        return $res->success('SubCategoria adicionada com sucesso')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, shop_category $shopping, shop_sub_category $category)
    {
        if (!config('app.plugins.shopping')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        return $this->view('Shop.admin.categories.edit', compact('shopping', 'category'))->title('Editar SubCategoria de ' . $category->name);
    }

    public function update(request $req, responder $res, shop_category $shopCategory, shop_sub_category $shopSubCategory)
    {
        if (!config('app.plugins.shopping')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        $validate = $req->check([
            'name'            => 'required|string|min:3|max:30|unique:mucrm_shop_sub_categories,name,' . $shopSubCategory->id . ',id,category_id,' . $shopCategory->id,
            'level'           => 'required|in:0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15',
            'luck'            => 'required|boolean',
            'skill'           => 'required|boolean',
            'aditional'       => 'required|in:0,16,28',
            'excellent_count' => 'required|in:0,1,2,3,4,5,6',
            'tax_excellent'   => 'required|integer',
            'tax_luck'        => 'required|integer',
            'tax_skill'       => 'required|integer',
            'tax_level'       => 'required|integer',
        ], $this->messages());

        $validate['slug'] = str::slugfy($validate['name']);

        $shopSubCategory->update($validate);

        return $res->success('SubCategoria atualizada com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_sub_category $category)
    {
        if (!config('app.plugins.shopping')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        $category->items()->delete();
        $category->delete();

        return $res->success('SubCategoria deletada com sucesso')->back();
    }

    public function toggle_active(request $req, responder $res, shop_sub_category $category)
    {
        if (!config('app.plugins.shopping')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        $category->update([
            'active' => !$category->active,
        ]);

        return $res->success('SubCategoria atualizada com sucesso')->back();
    }

    public function reorder(request $req, responder $res, shop_category $shopping)
    {
        $orderedIds = $req->input('categories_order');

        if (!empty($orderedIds)) {
            \DB::transaction(function () use ($orderedIds, $shopping) {
                foreach ($orderedIds as $index => $id) {
                    $shopping->sub_categories()->where('id', $id)
                        ->update(['order_view' => $index + 1]);
                }
            });
        }

        return $res->success('Ordem atualizada com sucesso!')->back();
    }
}
