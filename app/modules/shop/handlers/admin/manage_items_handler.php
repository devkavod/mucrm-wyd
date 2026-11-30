<?php

namespace MUCRM\modules\shop\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\shop_item;

class manage_items_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function index(request $req, responder $res)
    {
        $query = shop_item::query();

        if ($req->has('search')) {
            $query->where('name', 'like', '%' . $req->input('search') . '%');
        }

        if ($req->has('section')) {
            $query->where('section', $req->input('section'));
        }

        if($req->has('id_item')){
            $query->where('id_item', $req->input('id_item'));
        }

        $items = $query->paginate(12);

        return $this->view('Shop.admin.manage.index', compact('items'))->title('Todos os Itens');
    }

    public function create()
    {
        return $this->view('Shop.admin.manage.create')->title('Novo Item');
    }

    protected function messages(): array
    {
        return [
            'name.required'           => 'O nome é obrigatório',
            'name.string'             => 'O nome deve ser uma string',
            'name.min'                => 'O nome deve ter no mínimo 3 caracteres',
            'name.max'                => 'O nome deve ter no máximo 30 caracteres',
            'name.unique'             => 'O nome já existe',
            'section.required'        => 'A seção é obrigatória',
            'section.string'          => 'A seção deve ser uma string',
            'id_item.required'        => 'O índice do ID do item é obrigatório',
            'id_item.integer'         => 'O índice do ID do item deve ser um inteiro',
            'x.required'              => 'A largura é obrigatória',
            'x.integer'               => 'A largura deve ser um inteiro',
            'y.required'              => 'A altura é obrigatória',
            'y.integer'               => 'A altura deve ser um inteiro',
            'req_strength.required'   => 'A força requerida é obrigatória',
            'req_strength.integer'    => 'A força requerida deve ser um inteiro',
            'req_dexterity.required'  => 'A agilidade requerida é obrigatória',
            'req_dexterity.integer'   => 'A agilidade requerida deve ser un inteiro',
            'req_energy.required'     => 'A energia requerida é obrigatória',
            'req_energy.integer'      => 'A energia requerida deve ser um inteiro',
            'req_vitality.required'   => 'A vitalidade requerida é obrigatória',
            'req_vitality.integer'    => 'A vitalidade requerida deve ser um inteiro',
            'req_leadership.required' => 'O comando requerido é obrigatório',
            'req_leadership.integer'  => 'O comando requerido deve ser um inteiro',
            'req_level.required'      => 'O nível requerido é obrigatório',
            'req_level.integer'       => 'O nível requerido deve ser um inteiro',
            'dw.required'             => 'A configuração de DW é obrigatória',
            'dw.integer'              => 'A configuração de DW deve ser um inteiro',
            'dk.required'             => 'A configuração de DK é obrigatória',
            'dk.integer'              => 'A configuração de DK deve ser um inteiro',
            'fe.required'             => 'A configuração de FE é obrigatória',
            'fe.integer'              => 'A configuração de FE deve ser un inteiro',
            'mg.required'             => 'A configuração de MG é obrigatória',
            'mg.integer'              => 'A configuração de MG deve ser um inteiro',
            'dl.required'             => 'A configuração de DL é obrigatória',
            'dl.integer'              => 'A configuração de DL deve ser um inteiro',
            'su.required'             => 'A configuração de SU é obrigatória',
            'su.integer'              => 'A configuração de SU deve ser um inteiro',
            'rf.required'             => 'A configuração de RF é obrigatória',
            'rf.integer'              => 'A configuração de RF deve ser um inteiro',
            'defense.required'        => 'O valor de defesa é obrigatório',
            'defense.integer'         => 'O valor de defesa deve ser um inteiro',
            'attackspeed.required'    => 'A velocidade de ataque é obrigatória',
            'attackspeed.integer'     => 'A velocidade de ataque deve ser um inteiro',
            'damage_min.required'     => 'O dano mínimo é obrigatório',
            'damage_min.integer'      => 'O dano mínimo deve ser um inteiro',
            'damage_max.required'     => 'O dano máximo é obrigatório',
            'damage_max.integer'      => 'O dano máximo deve ser um inteiro',
            'durability.required'     => 'A durabilidade é obrigatória',
            'durability.integer'      => 'A durabilidade deve ser um inteiro',
            'use_level.required'      => 'O nível de uso é obrigatório',
            'use_level.integer'       => 'O nível de uso deve ser um inteiro',
        ];
    }

    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'name'           => 'required|string|min:3|max:30|unique:mucrm_shop_items,name',
            'section'        => 'required|string',
            'id_item'        => 'required|integer',
            'x'              => 'required|integer',
            'y'              => 'required|integer',
            'req_strength'   => 'required|integer',
            'req_dexterity'  => 'required|integer',
            'req_energy'     => 'required|integer',
            'req_vitality'   => 'required|integer',
            'req_leadership' => 'required|integer',
            'req_level'      => 'required|integer',
            'dw'             => 'required|integer',
            'dk'             => 'required|integer',
            'fe'             => 'required|integer',
            'mg'             => 'required|integer',
            'dl'             => 'required|integer',
            'su'             => 'required|integer',
            'rf'             => 'required|integer',
            'defense'        => 'required|integer',
            'attackspeed'    => 'required|integer',
            'damage_min'     => 'required|integer',
            'damage_max'     => 'required|integer',
            'durability'     => 'required|integer',
            'use_level'      => 'required|integer',
        ], $this->messages());

        if (shop_item::where('section', $validate['section'])->where('id_item', $validate['id_item'])->exists()) {
            return $res->error('Este item já foi adicionado.')->back();
        }

        if (!$req->file('image')) {
            return $res->error('A imagem é obrigatória')->back();
        }

        if (uploaded_file::has('image')) {
            $file = uploaded_file::resolve('image');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }
            $fileName = "{$validate['section']}-{$validate['id_item']}.gif";
            $file->store("platform/items", $fileName);
            $validate['image'] = $fileName;
        }

        shop_item::create($validate);

        return $res->success('Loja adicionada com sucesso')->back();
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function edit(request $req, responder $res, shop_item $item)
    {
        return $this->view('Shop.admin.manage.edit', compact('item'))->title('Editar Item ' . $item->name);
    }

    public function update(request $req, responder $res, shop_item $item)
    {
        $validate = $req->check([
            'name'           => 'required|string|min:3|max:30|unique:mucrm_shop_items,name,' . $item->id . ',id',
            'section'        => 'required|string',
            'id_item'        => 'required|integer',
            'x'              => 'required|integer',
            'y'              => 'required|integer',
            'req_strength'   => 'required|integer',
            'req_dexterity'  => 'required|integer',
            'req_energy'     => 'required|integer',
            'req_vitality'   => 'required|integer',
            'req_leadership' => 'required|integer',
            'req_level'      => 'required|integer',
            'dw'             => 'required|integer',
            'dk'             => 'required|integer',
            'fe'             => 'required|integer',
            'mg'             => 'required|integer',
            'dl'             => 'required|integer',
            'su'             => 'required|integer',
            'rf'             => 'required|integer',
            'defense'        => 'required|integer',
            'attackspeed'    => 'required|integer',
            'damage_min'     => 'required|integer',
            'damage_max'     => 'required|integer',
            'durability'     => 'required|integer',
            'use_level'      => 'required|integer',
        ], $this->messages());

        if (!$item) {
            return $res->error('Item não encontrado no shopping.')->back();
        }

        if (uploaded_file::has('image')) {
            $file = uploaded_file::resolve('image');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            if ($item->image) {
                uploaded_file::delete('platform/items/' . $item->image);
            }
            $fileName = "{$item->section}-{$item->id_item}.gif";
            $file->store("platform/items", $fileName);
            $validate['image'] = $fileName;
        }

        $item->update($validate);

        return $res->success('Item atualizado com sucesso')->back();
    }

    public function release_in_market(request $req, responder $res, shop_item $item)
    {
        if (!$item) {
            return $res->back('admin.shoppings.items');
        }

        $item->update([
            'active_in_market' => !$item->active_in_market,
        ]);

        return $res->success('Item liberado para vender no mercado.')->back();
    }

    public function release_in_workshop(request $req, responder $res, shop_item $item)
    {
        if (!$item) {
            return $res->back('admin.shoppings.items');
        }

        $liberado = !$item->active_in_workshop;

        $item->update([
            'active_in_workshop' => $liberado,
        ]);

        return $res->success(
            $liberado ? 'Item liberado para o Workshop.' : 'Item bloqueado no Workshop.'
        )->back();
    }

    public function delete(request $req, responder $res, shop_item $item)
    {
        $item->load('offers', 'combo_items', 'market_items');

        if ($item->offers || $item->combo_items || $item->market_items) {
            return $res->error(
                'Não dá pra apagar: item em uso na loja, combo ou com anúncio no mercado.'
            )->back();
        }

        if ($item->image) {
            uploaded_file::delete('platform/items/' . $item->image);
        }

        $item->delete();

        return $res->success('Item removido com sucesso')->back('admin.shoppings.items');
    }
}
