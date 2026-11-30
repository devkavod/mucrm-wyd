<?php

namespace MUCRM\modules\shop\handlers\admin\combo;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_combo_package, shop_combo_package_item, shop_item};

class item_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping_combo')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    public function index(request $req, responder $res, shop_combo_package $category)
    {
        $category->load('subCategory');

        $query = $category->items()->with('proto');

        if ($req->has('search')) {
            $query->where_has('proto', function ($q) use ($req) {
                $q->where('name', 'like', '%' . $req->input('search') . '%');
            });
        }

        if ($req->has('section')) {
            $query->where_has('proto', function ($q) use ($req) {
                $q->where('section', $req->input('section'));
            });
        }

        $items = $query->paginate(12);

        return $this->view('Shop.admin.combo.packages.items.index', compact('items', 'category'))->title('Itens');
    }

    public function items(request $req, responder $res, shop_combo_package $category)
    {
        $category->load('subCategory');
        $search  = $req->input('search');
        $section = $req->input('section', 0);

        $items = shop_item::query()
            ->where("section", $section)
            ->where("name", "like", "%{$search}%")
            ->where_doesnt_have('combo_items', function ($q) use ($category) {
                $q->where('package_id', $category->id);
            })
            ->paginate(12);

        return $this->view('Shop.admin.combo.packages.items.all', compact('items', 'category'))->title('Itens');
    }

    public function add_item(request $req, responder $res, shop_combo_package $category)
    {
        $validate = $req->check([
            'item_id'   => 'required|exists:mucrm_shop_items,id',
            'quantity'  => 'required|numeric',
            'excellent' => $this->excellent_rule(shop_item::find($req->input('item_id'))),
        ]);

        if ($category->items()->where('item_proto_id', $validate['item_id'])->exists()) {
            return $res->error('Este item já foi adicionado.')->back();
        }

        $category->items()->create([
            'item_proto_id' => $validate['item_id'],
            'quantity'      => $validate['quantity'],
            'excellent'     => $validate['excellent'],
        ]);

        return $res->success('Item adicionado com sucesso')->back();
    }

    public function update(request $req, responder $res, shop_combo_package_item $item)
    {
        $item->load('proto');

        $validate = $req->check([
            'quantity'  => 'required|numeric',
            'excellent' => $this->excellent_rule($item->proto),
        ]);

        $item->update($validate);

        return $res->success('Item atualizado com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_combo_package_item $item)
    {
        $item->delete();

        return $res->success('Item deletado com sucesso')->back();
    }

    private function excellent_rule(?object $proto): string
    {
        return 'required|numeric|in:0,3,5,6';
    }
}
