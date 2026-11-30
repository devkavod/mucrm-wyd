<?php

namespace MUCRM\modules\shop\handlers\admin\combo;

use MUCRM\engine\support\{request, responder, str};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_combo_category, shop_combo_sub_category};

class category_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping_combo')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    public function index(request $req, responder $res, shop_combo_category $shopping)
    {
        $categories = $shopping->sub_categories()->with_count('packages')->order_by('order_view', 'asc')->get();

        return $this->view('Shop.admin.combo.categories.index', compact('categories', 'shopping'))->title('SubCategorias');
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function create(request $req, responder $res, shop_combo_category $shopping)
    {
        if (!config('app.plugins.shopping')) {
            return $res->error('Plugin desativado')->back('admin.dashboard');
        }

        return $this->view('Shop.admin.combo.categories.create', compact('shopping'))->title('Nova SubCategoria de ' . $shopping->name);
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório',
            'name.string'   => 'O nome deve ser uma string',
            'name.min'      => 'O nome deve ter no mínimo 3 caracteres',
            'name.max'      => 'O nome deve ter no máximo 30 caracteres',
            'name.unique'   => 'O nome já existe',
        ];
    }

    public function store(request $req, responder $res, shop_combo_category $shopCategory)
    {
        $validate = $req->check([
            'name' => 'required|string|min:3|max:30|unique:mucrm_shop_combo_sub_categories,name,null,id,category_id,' . $shopCategory->id,
        ], $this->messages());

        $validate['slug'] = str::slugfy($validate['name']);

        $shopCategory->sub_categories()->create($validate);

        return $res->success('SubCategoria adicionada com sucesso')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, shop_combo_category $shopping, shop_combo_sub_category $category)
    {
        return $this->view('Shop.admin.combo.categories.edit', compact('shopping', 'category'))->title('Editar SubCategoria de ' . $category->name);
    }

    public function update(request $req, responder $res, shop_combo_category $shopCategory, shop_combo_sub_category $shopSubCategory)
    {
        $validate = $req->check([
            'name' => 'required|string|min:3|max:30|unique:mucrm_shop_combo_sub_categories,name,' . $shopSubCategory->id . ',id,category_id,' . $shopCategory->id,
        ], $this->messages());

        $validate['slug'] = str::slugfy($validate['name']);

        $shopSubCategory->update($validate);

        return $res->success('SubCategoria atualizada com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_combo_sub_category $category)
    {
        $category->packages()->drop('items');
        $category->delete();

        return $res->success('SubCategoria deletada com sucesso')->back();
    }

    public function toggle_active(request $req, responder $res, shop_combo_sub_category $category)
    {
        $category->update([
            'active' => !$category->active,
        ]);

        return $res->success('SubCategoria atualizada com sucesso')->back();
    }

    public function reorder(request $req, responder $res, shop_combo_category $shopping)
    {
        $orderedIds = $req->input('categories_order');

        if (!empty($orderedIds)) {
            \DB::transaction(function () use ($orderedIds, $shopping) {
                foreach ($orderedIds as $key => $item) {
                    $shopping->sub_categories()->where('id', $item)->update([
                        'order_view' => $key + 1,
                    ]);
                }
            });
        }

        return $res->success('Ordem atualizada com sucesso!')->back();
    }
}
