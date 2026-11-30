<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class character_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.characters")->title('Configurações de Classes');
    }

    public function update(request $req, responder $res)
    {
        $req->check([
            'classes' => 'required|array',
        ]);

        $classesInput  = $req->input('classes', []);
        $updatePayload = [];

        foreach ($classesInput as $id => $data) {

            $isActive = ($data['active'] === 'true');

            $updatePayload["character.classes.{$id}.active"]     = $isActive;
            $updatePayload["character.classes.{$id}.name"]       = trim($data['name']);
            $updatePayload["character.classes.{$id}.short_name"] = trim($data['short_name']);
        }

        config_write::set_many($updatePayload);

        return $res->success('Configurações de classes salvas com sucesso!')->back('admin.config.character');
    }
}
