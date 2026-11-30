<?php

namespace MUCRM\modules\package\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\package\models\package;

class package_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    protected array $messages = [
        'title.required'        => 'O título do pacote é obrigatório.',
        'type.required'         => 'O tipo de pacote é obrigatório.',
        'type.in'               => 'Tipo de pacote inválido. Selecione Gold, VIP ou Combo.',
        'price.required'        => 'O preço do pacote é obrigatório.',
        'price.numeric'         => 'O preço deve ser um valor numérico válido.',
        'quantity_coin.integer' => 'A quantidade de moedas deve ser um número inteiro.',
        'quantity_vip.integer'  => 'A quantidade de dias deve ser um número inteiro.',
        'type_coin.integer'     => 'O ID da moeda deve ser um número inteiro.',
        'type_vip.integer'      => 'O ID do VIP deve ser um número inteiro.',
        'coin_discount.integer' => 'O ID da moeda de desconto deve ser um número inteiro.',
        'active.boolean'        => 'O status ativo deve ser verdadeiro ou falso.',
    ];

    public function __invoke()
    {
        $packages = package::order_by('created_at', 'DESC')->paginate(12);

        return $this->view("package.admin.index", [
            'packages' => $packages,
        ])->title('Loja de Pacotes e VIPs');
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function create(request $req, responder $res)
    {
        $coinIds = array_column(config('user.coins') ?? [], 'name');
        $vipIds  = config('app.vip.types') ?? [];

        return $this->view("package.admin.create", [
            'coinIds' => $coinIds,
            'vipIds'  => $vipIds,
        ])->title('Gerenciar Pacotes de VIP & Moedas');
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, package $package)
    {
        $coinIds = array_column(config('user.coins') ?? [], 'name');
        $vipIds  = config('app.vip.types') ?? [];

        return $this->view("package.admin.edit", [
            'package' => $package,
            'coinIds' => $coinIds,
            'vipIds'  => $vipIds,
        ])->title('Editar Pacote de VIP & Moedas');
    }

    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'title'         => 'required|string|max:150',
            'description'   => 'nullable|string|max:150',
            'type'          => 'required|in:gold,vip,combo',
            'price'         => 'required|numeric|min:0',
            'quantity_coin' => 'nullable|integer|min:0',
            'quantity_vip'  => 'nullable|integer|min:0',
            'type_coin'     => 'nullable|integer|min:0',
            'type_vip'      => 'nullable|integer|min:0',
            'coin_discount' => 'nullable|integer|min:0',
            'active'        => 'required|boolean',
        ], $this->messages);

        if (($validate['type'] == "gold" || $validate['type'] == "combo") && isset($validate['coin_discount'], $validate['type_coin'])) {
            if ($validate["coin_discount"] == $validate['type_coin']) {
                return $res->with_input('coin_discount', 'A moeda de entrega não pode ser igual a moeda de desconto.')->back();
            }
        }

        $fileName = null;

        if (uploaded_file::has('image')) {
            $image    = uploaded_file::resolve('image');
            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp('platform/packages', $fileName, 400, 400, 85);
        }

        package::create([
            'title'         => $validate['title'],
            'description'   => $validate['description'],
            'image'         => $fileName,
            'coin_discount' => $validate['coin_discount'] ?? 0,
            'type'          => $validate['type'],
            'price'         => $validate['price'],
            'quantity_coin' => $validate['quantity_coin'] ?? 0,
            'quantity_vip'  => $validate['quantity_vip'] ?? 0,
            'type_coin'     => $validate['type_coin'] ?? 0,
            'type_vip'      => $validate['type_vip'] ?? 0,
            'active'        => $validate['active'],
        ]);

        return $res->success('Pacote cadastrado com sucesso!')->back();
    }

    public function update(request $req, responder $res, package $package)
    {
        $validate = $req->check([
            'title'         => 'required|string|max:150',
            'description'   => 'nullable|string|max:150',
            'type'          => 'required|in:gold,vip,combo',
            'price'         => 'required|numeric|min:0',
            'quantity_coin' => 'nullable|integer|min:0',
            'quantity_vip'  => 'nullable|integer|min:0',
            'type_coin'     => 'nullable|integer|min:0',
            'type_vip'      => 'nullable|integer|min:0',
            'coin_discount' => 'nullable|integer|min:0',
            'active'        => 'required|boolean',
        ], $this->messages);

        if (($validate['type'] == "gold" || $validate['type'] == "combo") && isset($validate['coin_discount'], $validate['type_coin'])) {
            if ($validate["coin_discount"] == $validate['type_coin']) {
                return $res->with_input('coin_discount', 'A moeda de entrega não pode ser igual a moeda de desconto.')->back();
            }
        }

        if (uploaded_file::has('image')) {
            $image = uploaded_file::resolve('image');

            if (!empty($package->image)) {
                uploaded_file::delete('platform/packages/' . $package->image);
            }
            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp('platform/packages', $fileName, 400, 400, 85);
            $package->image = $fileName;
        }

        $package->update([
            'title'         => $validate['title'],
            'description'   => $validate['description'],
            'image'         => $package->image,
            'coin_discount' => $validate['coin_discount'] ?? 0,
            'type'          => $validate['type'],
            'price'         => $validate['price'],
            'quantity_coin' => $validate['quantity_coin'] ?? 0,
            'quantity_vip'  => $validate['quantity_vip'] ?? 0,
            'type_coin'     => $validate['type_coin'] ?? 0,
            'type_vip'      => $validate['type_vip'] ?? 0,
            'active'        => $validate['active'],
        ]);

        return $res->success('Pacote updated com sucesso!')->back();
    }

    public function delete(request $req, responder $res, package $package)
    {
        if (!$package) {
            return $res->error('Pacote não encontrado!')->back();
        }

        $package->delete();

        return $res->success('Pacote deletado com sucesso!')->back();
    }

    public function toggle_active(request $req, responder $res, package $package)
    {
        $package->update([
            'active' => !$package->active,
        ]);

        return $res->success('Status alterado com sucesso!')->back();
    }

    public function toggle_activePlugin(request $req, responder $res)
    {
        $plugin = config('app.plugins.packages');

        config_write::set('app.plugins.packages', !$plugin);

        $message = $plugin ? 'Plugin ativado com sucesso' : 'Plugin desativado com sucesso';

        return $res->success($message)->back();
    }
}
