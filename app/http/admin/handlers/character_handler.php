<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\character;

class character_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /**
     * Exibe a listagem paginada de personagens, com suporte a busca.
     *
     * @param request $req
     * @return void
     */
    public function index(request $req)
    {
        $characters = character::query()->select("Name", "AccountID", "cLevel", "CtlCode");

        if ($search = $req->search) {
            $characters->where("Name", "like", "%{$search}%")
                ->or_where("AccountID", "like", "%{$search}%");
        }

        $characters = $characters->paginate(12);

        $this->view("panels.admin.character.index", compact("characters"))->title('Personagens');
    }

    /**
     * Exibe o formulário de edição de um personagem.
     *
     * @param character $character
     * @return void
     */
    public function edit(character $character)
    {
        $this->view("panels.admin.character.edit", compact("character"))->title('Gerenciar personagem');
    }

    /**
     * Valida e atualiza os dados e status (pontos e nível) do personagem.
     *
     * @param request $req
     * @param responder $res
     * @param character $character
     * @return mixed
     */
    public function update(request $req, responder $res, character $character)
    {
        $validate = $req->check([
            "strength"  => "required|integer",
            "dexterity" => "required|integer",
            "vitality"  => "required|integer",
            "energy"    => "required|integer",
            "command"   => "nullable|integer",
            "class"     => "required|integer",
            "c_level"    => "required|integer",
            "ctl_code"   => "required|in:0,1," . config('user.code_staff'),
            "resets"    => "required|integer",
            "resets_daily" => "required|integer",
            "resets_weekly" => "required|integer",
            "resets_monthly" => "required|integer",
            "mresets" => "required|integer",
        ], [
            "strength.required"  => 'O campo Força é obrigatório.',
            "dexterity.required" => 'O campo Agilidade é obrigatório.',
            "vitality.required"  => 'O campo Vitalidade é obrigatório.',
            "energy.required"    => 'O campo Energia é obrigatório.',
            "class.required"     => 'O campo Classe é obrigatório.',
            "c_level.required"    => 'O campo Level é obrigatório.',
            "ctl_code.required"   => 'O campo Status é obrigatório.',
            "ctl_code.in"         => 'O campo Status é inválido.',
            "resets.required"    => 'O campo Resets é obrigatório.',
            "resets_daily.required" => 'O campo Resets Diário é obrigatório.',
            "resets_weekly.required" => 'O campo Resets Semanal é obrigatório.',
            "resets_monthly.required" => 'O campo Resets Mensal é obrigatório.',
            "mresets.required" => 'O campo M.Resets é obrigatório.',
            "resets.integer"    => 'O campo Resets deve ser um número inteiro.',
            "resets_daily.integer" => 'O campo Resets Diário deve ser um número inteiro.',
            "resets_weekly.integer" => 'O campo Resets Semanal deve ser um número inteiro.',
            "resets_monthly.integer" => 'O campo Resets Mensal deve ser um número inteiro.',
            "mresets.integer" => 'O campo M.Resets deve ser um número inteiro.',
        ]);

$character->load('account');

        if ($character->account->account_is_connected()) {
            return $res->error('Este usuário está conectado no servidor.')->back();
        }

        if (!(config('character.classes')[$validate['class']]['active'] ?? false)) {
            return $res->error('Esta classe está desativada no servidor.')->back();
        }

        $maxPoints = (int) 65000;
        $maxLevel  = (int) str_replace(['.', ','], '', config('app.server.max_level'));

        $levelError = match (true) {
            $validate['c_level'] < 1         => 'Level inválido.',
            $validate['c_level'] > $maxLevel => 'O personagem já atingiu o nível máximo.',
            default                         => null
        };

        if ($levelError) {
            return $res->error($levelError)->back();
        }

        $stats = ['strength' => 'Força', 'dexterity' => 'Agilidade', 'vitality' => 'Vitalidade', 'energy' => 'Energia', 'command' => 'Comando'];

        foreach ($stats as $key => $label) {
            if (($validate[$key] ?? 0) > $maxPoints) {
                return $res->error('O status ' . $label . ' atingiu o limite máximo permitido.')->back();
            }
        }

        $character->Strength  = $validate['strength'];
        $character->Dexterity = $validate['dexterity'];
        $character->Vitality  = $validate['vitality'];
        $character->Energy    = $validate['energy'];
        $character->Class     = $validate['class'];
        $character->cLevel    = $validate['c_level'];
        $character->CtlCode   = $validate['ctl_code'];

        $character->{config('user.character.columns_profile.resets')}    = $validate['resets'];
        $character->{config('user.character.columns_profile.resets_daily')} = $validate['resets_daily'];
        $character->{config('user.character.columns_profile.resets_weekly')} = $validate['resets_weekly'];
        $character->{config('user.character.columns_profile.resets_monthly')} = $validate['resets_monthly'];
        $character->{config('user.character.columns_profile.mresets')} = $validate['mresets'];

        if (in_array($character->Class, [64, 65])) {
            $character->Command = $validate['command'];
        }

        $character->save();

        return $res->success('Personagem atualizado com sucesso!')->back("admin.characters.edit", ['character' => $character->Name]);
    }

    /**
     * Altera somente o nickname (Character.Name + slot em AccountCharacter).
     * Separado do update geral porque unique:Character,Name quebra o form principal.
     */
    public function update_nickname(request $req, responder $res, character $character)
    {
        $character->load('account.account_character');
        if ($character->account->account_is_connected()) {
            return $res->error('Este usuário está conectado no servidor.')->back();
        }

        $validate = $req->check([
            'nickname' => 'required|min:2|alphanumeric|max:10|unique:Character,Name',
        ], [
            'nickname.required'     => 'O nickname é obrigatório.',
            'nickname.min'          => 'O nickname deve ter no mínimo 2 caracteres.',
            'nickname.max'          => 'O nickname deve ter no máximo 10 caracteres.',
            'nickname.unique'       => 'Este nickname já está em uso.',
            'nickname.alphanumeric' => 'O nickname deve conter apenas letras e números.',
        ]);

        $newName = $validate['nickname'];
        $oldName = (string) $character->Name;

        if (strcasecmp($newName, $oldName) === 0) {
            return $res->error('Informe um nickname diferente do atual.')->back();
        }

        \DB::transaction(function () use ($character, $oldName, $newName) {
            $accountCharacter = $character->account->account_character;
            if ($accountCharacter) {
                $gameIDC = array_search($oldName, $accountCharacter->to_array(), true);
                if ($gameIDC === false) {
                    $gameIDC = array_search($oldName, $accountCharacter->to_array()) ?: '';
                }

                if ($gameIDC) {
                    $accountCharacter->$gameIDC = $newName;
                    $accountCharacter->save();
                }
            }

            $character->set_attribute('Name', $newName);
            $character->save();
        });

        return $res->success('Nickname alterado com sucesso!')
            ->back('admin.characters.edit', ['character' => $newName]);
    }

    /**
     * Alterna o status de bloqueio do personagem (CtlCode).
     *
     * @param request $req
     * @param responder $res
     * @param character $character
     * @return mixed
     */
    public function toggle_block(request $req, responder $res, character $character)
    {
        $character->CtlCode = $character->CtlCode == 1 ? 0 : 1;
        $character->save();

        return $res->success($character->CtlCode == 1 ? 'Personagem blocked com sucesso!' : 'Personagem ativado com sucesso!')
            ->back();
    }
}
