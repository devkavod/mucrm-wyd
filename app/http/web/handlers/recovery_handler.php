<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\shared\jobs\send_email_recovery;

class recovery_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página principal de recuperação de senha.
     *
     * @return mixed
     */
    public function index()
    {
        return $this->view("recovery_password")->title('Recuperar Senha');
    }

    public function send(request $req, responder $res)
    {
        $rateLimiter = new rate_limiter();

        $key = 'recovery_attempts:' . $req->ip();

        if ($rateLimiter->too_many_attempts($key, 300)) {
            $segundos = $rateLimiter->available_in($key);

            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->error('Tente novamente em ' . $tempoMsg . '.')->back();
        }

        $req->check([
            "email" => "required|email",
        ]);

        $user = user::query()->where("mail_addr", $req->input("email"))->first();

        if (!$user) {
            return $res->with_input('email', 'Não encontramos uma conta associada a esse endereço de email.')->back();
        }

        send_email_recovery::dispatch([
            'email'     => $user->mail_addr,
            'memb_name' => $user->memb_name,
            'memb___id' => $user->memb___id,
            'memb__pwd' => $user->memb__pwd,
        ]);

        $rateLimiter->hit($key, 5);

        return $res->success('Um email de recuperação de senha foi enviado para o seu endereço de email.')->back();
    }
}
