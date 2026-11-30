<?php

namespace MUCRM\modules\shop\handlers\admin\combo;

use MUCRM\engine\support\{request, responder, str, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_combo_package, shop_combo_sub_category};
use MUCRM\shared\services\vault\data\shop_item_options;

class category_package_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping_combo')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    public function index(request $req, responder $res, shop_combo_sub_category $shopping)
    {
        $shopping->load('category');
        $packages = $shopping->packages()->with('subCategory.category')->with_count('items');

        if ($req->input('search') && !empty($req->input('search'))) {
            $packages->where('name', 'like', '%' . $req->input('search') . '%');
        }

        if ($req->input('order') == 'asc' || $req->input('order') == 'desc') {
            $packages->order_by('price', $req->input('order'));
        }

        $packages = $packages->paginate(12);

        return $this->view('Shop.admin.combo.packages.index', compact('packages', 'shopping'))->title('Pacotes');
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function create(request $req, responder $res, shop_combo_sub_category $shopping)
    {
        return $this->view('Shop.admin.combo.packages.create', compact('shopping'))->title('Novo Pacote do Shopping: ' . $shopping->name);
    }

    protected function messages(): array
    {
        return [
            'name.required'          => 'O nome é obrigatório',
            'name.string'            => 'O nome deve ser uma string',
            'name.min'               => 'O nome deve ter no mínimo 3 caracteres',
            'name.max'               => 'O nome deve ter no máximo 30 caracteres',
            'name.unique'            => 'O nome já existe',
            'level.required'         => 'O level é obrigatório',
            'level.in'               => 'O level deve ser 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15',
            'luck.required'          => 'O luck é obrigatório',
            'luck.boolean'           => 'O luck deve ser true ou false',
            'skill.required'         => 'O skill é obrigatório',
            'skill.boolean'          => 'O skill deve ser true ou false',
            'aditional.required'     => 'O adicional é obrigatório',
            'excellent.required'     => 'O excellent_count é obrigatório',
            'socket_1.required'      => 'O socket precisa ter um status',
            'socket_2.required'      => 'O socket precisa ter um status',
            'socket_3.required'      => 'O socket precisa ter um status',
            'socket_4.required'      => 'O socket precisa ter um status',
            'socket_5.required'      => 'O socket precisa ter um status',
            'harmony_opt.required'   => 'A opção Harmony é obrigatória.',
            'elemental_opt.required' => 'A opção Elemental é obrigatória.',
            'ancient_opt.required'   => 'A opção Ancient é obrigatória.',
            'price.required'         => 'O preço é obrigatório.',
            'price.integer'          => 'O preço deve ser um número inteiro.',
            'price.min'              => 'O preço mínimo permitido é :min.',
        ];
    }

    public function store(request $req, responder $res, shop_combo_sub_category $shopSubCategory)
    {
        $validate = $req->check($this->packageRules($shopSubCategory->id), $this->messages());
        $validate = $this->applyDisabledSockets($validate);

        if (uploaded_file::has('image')) {
            $file = uploaded_file::resolve('image');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            $fileName = md5($file->get_client_original_name()) . '.webp';
            $file->store_as_webp('platform/combo', $fileName, 300, 350);
            $validate['image'] = $fileName;
        }

        $validate['slug'] = str::slugfy($validate['name']);

        $shopSubCategory->packages()->create($validate);

        return $res->success('Pacote adicionado com sucesso')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, shop_combo_sub_category $shopping, shop_combo_package $package)
    {
        return $this->view('Shop.admin.combo.packages.edit', compact('shopping', 'package'))->title('Editar Pacote');
    }

    public function update(request $req, responder $res, shop_combo_sub_category $shopping, shop_combo_package $package)
    {
        $validate = $req->check($this->packageRules($shopping->id, $package->id), $this->messages());
        $validate = $this->applyDisabledSockets($validate);

        if (uploaded_file::has('image')) {
            $file = uploaded_file::resolve('image');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            if ($package->image) {
                uploaded_file::delete('platform/combo/' . $package->image);
            }

            $fileName = md5($file->get_client_original_name()) . '.webp';
            $file->store_as_webp('platform/combo', $fileName, 300, 350);
            $validate['image'] = $fileName;
        }

        $validate['slug'] = str::slugfy($validate['name']);

        $package->update($validate);

        return $res->success('Pacote atualizado com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_combo_package $package)
    {
        $package->items()->delete();

        if ($package->image) {
            uploaded_file::delete('platform/combo/' . $package->image);
        }

        $package->delete();

        return $res->success('Pacote deletado com sucesso')->back();
    }

    public function toggle_active(request $req, responder $res, shop_combo_package $package)
    {
        $package->update([
            'active' => !$package->active,
        ]);

        return $res->success('Pacote atualizado com sucesso')->back();
    }

    private function packageRules($subCategoryId, $packageId = null): array
    {
        $nameUnique = $packageId
            ? 'required|string|min:3|max:30|unique:mucrm_shop_combo_packages,name,' . $packageId . ',id,sub_category_id,' . $subCategoryId
            : 'required|string|min:3|max:30|unique:mucrm_shop_combo_packages,name,null,id,sub_category_id,' . $subCategoryId;

        $rules = [
            'name'            => $nameUnique,
            'level'           => 'required|in:0,1,2,3,5,6,7,8,9,10,11,12,13,14,15',
            'active'          => 'required|in:0,1',
            'luck'            => 'required|boolean',
            'skill'           => 'required|boolean',
            'aditional'       => 'required|in:0,16,28',
            'item_380_active' => 'required|in:0,1',
            'harmony_opt'     => 'required',
            'ancient_opt'     => 'required',
            'price'           => 'required|integer|min:0',
        ];

        if ((bool) config('webshop.sockets_enabled', false)) {
            $rules['socket_1'] = 'required';
            $rules['socket_2'] = 'required';
            $rules['socket_3'] = 'required';
            $rules['socket_4'] = 'required';
            $rules['socket_5'] = 'required';
        }

        return $rules;
    }

    private function applyDisabledSockets(array $validate): array
    {
        if (!(bool) config('webshop.sockets_enabled', false)) {
            $empty                = shop_item_options::SOCKET_EMPTY;
            $validate['socket_1'] = $empty;
            $validate['socket_2'] = $empty;
            $validate['socket_3'] = $empty;
            $validate['socket_4'] = $empty;
            $validate['socket_5'] = $empty;
        }

        return $validate;
    }
}
