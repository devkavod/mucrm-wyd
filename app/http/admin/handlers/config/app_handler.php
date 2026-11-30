<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\foundation\autoload_runtime;
use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\shared\services\theme_catalog;

class app_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.app")->title('Configurações do Site');
    }

    public function update(request $req, responder $res)
    {
        $scope = $req->route('scope', 'system');

        switch ($scope) {
            case 'system':
                return $this->update_system($req, $res);
            case 'server':
                return $this->update_server($req, $res);
            case 'register':
                return $this->update_register($req, $res);
            case 'vips':
                return $this->update_vips($req, $res);
            case 'castle':
                return $this->update_castle($req, $res);
            case 'donate':
                return $this->update_donate($req, $res);
            default:
                return $res->error('Escopo de configuração inválido.')->back('admin.config.website');
        }
    }

    private function update_system(request $req, responder $res)
    {
        $validate = $req->check([
            'admin_username' => 'required|string',
            'admin_password' => 'required|string',

            'theme'       => 'required|string',
            'master_key'  => 'required|string',
            'environment' => 'required|string',
            'debug'       => 'required',
            'timestamp'   => 'required|string',
            'server_status' => 'required',

            'mail_mailer'       => 'nullable|string',
            'mail_host'         => 'nullable|string',
            'mail_port'         => 'nullable',
            'mail_username'     => 'nullable|string',
            'mail_password'     => 'nullable|string',
            'mail_from_address' => 'nullable|email',
            'mail_from_name'    => 'nullable|string',
        ]);

        if (!(new theme_catalog())->is_selectable((string) $validate['theme'])) {
            return $res->error('Tema inválido ou indisponível.')->back('admin.config.website');
        }

        $isDebugActive = filter_var($validate['debug'], FILTER_VALIDATE_BOOLEAN);

        config_write::set_many([
            'app.admin.username' => $validate['admin_username'],
            'app.admin.password' => $validate['admin_password'],

            'system.theme'              => $validate['theme'],
            'system.license.master_key' => trim($validate['master_key']),
            'system.environment'        => $validate['environment'],
            'system.debug'              => $isDebugActive,
            'system.timestamp'          => $validate['timestamp'],
            'app.server.status'         => $validate['server_status'],
            'system.mail.mailer'       => $validate['mail_mailer'],
            'system.mail.host'         => $validate['mail_host'],
            'system.mail.port'         => (string) $validate['mail_port'],
            'system.mail.username'     => $validate['mail_username'],
            'system.mail.password'     => $validate['mail_password'],
            'system.mail.from.address' => $validate['mail_from_address'],
            'system.mail.from.name'    => $validate['mail_from_name'],
        ]);

        if ($validate['environment'] === 'production') {
            autoload_runtime::compile_cache();
            $message = 'Configurações salvas e cache de produção gerado com sucesso!';
        } else {
            autoload_runtime::clear_production_cache();
            $message = 'Configurações atualizadas com sucesso!';
        }

        return $res->success($message)
            ->back('admin.config.website');
    }

    private function update_server(request $req, responder $res)
    {
        $validate = $req->check([
            'server_name'       => 'required',
            'server_version'    => 'required',
            'server_experience' => 'required',
            'server_bug_bless'  => 'required',
            'server_max_points' => 'required',
            'server_max_level'  => 'required',
            'server_type_reset' => 'required',
            'db_version'        => 'required|in:1,2,3',
        ]);

        config_write::set_many([
            'app.server.name'       => $validate['server_name'],
            'app.server.version'    => $validate['server_version'],
            'app.server.experience' => $validate['server_experience'],
            'app.server.bug_bless'  => $validate['server_bug_bless'],
            'app.server.max_points' => $validate['server_max_points'],
            'app.server.max_level'  => $validate['server_max_level'],
            'app.server.type_reset' => $validate['server_type_reset'],
            'webshop.db_version'    => $validate['db_version'],
        ]);

        return $res->success('Configurações salvas')->back('admin.config.website');
    }

    private function update_register(request $req, responder $res)
    {
        $validate = $req->check([
            'curr_info_active' => 'required',
            'bonus_active'     => 'required',
            'bonus_time'       => 'required',
            'bonus_vip_type'   => 'required',
        ]);

        config_write::set_many([
            'app.curr_info'              => $validate['curr_info_active'],
            'app.sign_up_bonus.active'   => $validate['bonus_active'],
            'app.sign_up_bonus.time'     => $validate['bonus_time'],
            'app.sign_up_bonus.vip_type' => $validate['bonus_vip_type'],
        ]);

        return $res->success('Configurações salvas')->back('admin.config.website');
    }

    private function update_vips(request $req, responder $res)
    {
        $validate = $req->check([
            'vip_column' => 'required',
            'vip_types'  => 'required|array',
        ]);

        $vipArray = $req->input('vip_types', []);

        config_write::set_many([
            'app.vip.column' => $validate['vip_column'],
            'app.vip.types'  => $vipArray,
        ]);

        return $res->success('Configurações salvas')->back('admin.config.website');
    }

    private function update_castle(request $req, responder $res)
    {

        $validate = $req->check([
            'castle_siege_active'      => 'required',
            'castle_siege_next_battle' => 'required',
        ]);

        config_write::set_many([
            'app.castle_siege.active'      => $validate['castle_siege_active'],
            'app.castle_siege.next_battle' => $validate['castle_siege_next_battle'],
        ]);

        return $res->success('Configurações salvas')->back('admin.config.website');
    }

    private function update_donate(request $req, responder $res)
    {
        $validate = $req->check([
            'coin' => 'required',
        ]);

        $input = $req->all();
        $payload = [
            'user.donation.coin' => $validate['coin'],
        ];
        $anyActive = false;

        foreach (\MUCRM\modules\donate\support\donation_gateways::all() as $gateway) {
            $wantActive = filter_var($req->input($gateway->active_field(), false), FILTER_VALIDATE_BOOLEAN);

            if (!$gateway->implemented()) {
                $wantActive = false;
            }

            $error = $gateway->validate_save($input, $wantActive);
            if ($error !== null) {
                return $res->error($error)->back();
            }

            if ($wantActive) {
                $anyActive = true;
            }

            $payload = array_merge($payload, $gateway->config_payload($input, $wantActive));
        }

        if (!$anyActive) {
            return $res->error('Ative ao menos um meio de pagamento disponível.')->back();
        }

        config_write::set_many($payload);

        return $res->success('Configurações de doação salvas.')->back('admin.config.website');
    }
}
