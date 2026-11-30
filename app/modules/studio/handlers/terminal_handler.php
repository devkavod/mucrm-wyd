<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\studio\support\{studio_exception, studio_terminal};

/**
 * Endpoints JSON do terminal do MUCRM Studio.
 * Toda validação e execução ficam em studio_terminal (política) e na application do CLI.
 */
class terminal_handler extends handler
{
    /**
     * Comandos que o Studio pode executar (autocomplete e ajuda).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function commands(request $req, responder $res)
    {
        $res->header('Cache-Control', 'no-store');

        return $res->json([
            'ok'       => true,
            'commands' => (new studio_terminal())->commands(),
            'limits'   => ['max_execution_time' => (int) ini_get('max_execution_time')],
        ]);
    }

    /**
     * Executa uma linha de comando. Corpo JSON:
     * { "line": "php mucrm migrate:status", "confirm_token"?: "...", "confirm_text"?: "..." }
     * CSRF validado pelo dispatcher do engine (header X-CSRF-Token).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function run(request $req, responder $res)
    {
        $data  = $req->all();
        $line  = $data['line'] ?? null;
        $token = $data['confirm_token'] ?? null;
        $typed = $data['confirm_text'] ?? null;

        $res->header('Cache-Control', 'no-store');

        try {
            if (!is_string($line) || ($token !== null && !is_string($token)) || ($typed !== null && !is_string($typed))) {
                throw studio_exception::terminal('Requisição inválida.');
            }

            $result = (new studio_terminal())->run($line, $token, $typed);

            if (isset($result['confirmation'])) {
                return $res->json(['ok' => false] + $result, 428);
            }

            return $res->json(['ok' => $result['exit_code'] === 0] + $result);
        } catch (studio_exception $e) {
            return $res->json(['ok' => false, 'error' => $e->getMessage()], $e->getCode() ?: 422);
        }
    }
}
