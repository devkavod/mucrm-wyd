<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\engine\support\session;
use MUCRM\http\handler;

class auth_handler extends handler
{
    protected string $layout = "panels.admin._layouts.auth";

    /**
     * Exibe a página de login do painel administrativo.
     *
     * @return mixed
     */
    public function index()
    {
        $this->view("panels.admin.auth.login")->title('Login');
    }

    /**
     * Processa a tentativa de login do administrador.
     * Protegido contra força bruta: bloqueio após 5 tentativas por 10 segundos.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function login(request $req, responder $res)
    {
        $rateLimiter = new rate_limiter();
        $key         = 'admin_login_attempts:' . $req->ip();

        if ($rateLimiter->too_many_attempts($key, 60 * 5)) {
            $segundos = $rateLimiter->available_in($key);

            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->with_input("password", 'Tente novamente em ' . $tempoMsg . '.')->back();
        }

        $validate = $req->check([
            "account"  => "required|string|min:4|max:150",
            "password" => "required|string|min:4|max:150",
        ], [
            "account.required"  => 'Login é necessário para acessar esta página!',
            "account.min"       => 'Login deve ter pelo menos 4 caracteres!',
            "account.max"       => 'Login deve ter no máximo 150 caracteres!',
            "password.required" => 'O campo senha é obrigatório',
            "password.min"      => 'Senha deve ter pelo menos 6 caracteres',
            "password.max"      => 'Senha deve ter no máximo 10 caracteres',
        ]);

        $config = config("app.admin");

        if ($validate['account'] == $config['username'] && $validate['password'] == $config['password']) {
            $rateLimiter->clear($key);
            session::set('admin_session', true);

            $res->success('Seja bem-vindo ao painel de controle!')->to("admin.dashboard");
        }

        $rateLimiter->hit($key, 10);

        $res->with_input("password", 'Credenciales inválidas')->back("admin.auth");
    }

    /**
     * Realiza o logout do administrador e destrói a sessão.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function logout(request $req, responder $res)
    {
        session::regenerate();
        session::forget("admin_session");

        return $res->to("admin.auth");
    }
}
