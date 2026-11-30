<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\forum_post;
use MUCRM\modules\forum\support\{forum_errors, forum_service};

class like_handler extends handler
{
    public function toggle(request $req, responder $res, forum_post $post)
    {
        $account = (string) auth()->memb___id;

        try {
            $result = forum_service::toggle_like($account, $post);
        } catch (\Throwable $e) {
            // Só regras do fórum aparecem para o usuário; erro de banco vira genérico + log
            $message = forum_errors::user_message($e, 'like');

            if ($req->expects_json()) {
                return $res->json(['ok' => false, 'error' => $message], 422);
            }

            return $res->error($message)->back();
        }

        if ($req->expects_json()) {
            return $res->json([
                'ok'          => true,
                'liked'       => true,
                'likes_count' => $result['likes_count'],
                'already'     => !empty($result['already']),
            ]);
        }

        return $res->success(!empty($result['already']) ? 'Você já curtiu.' : 'Curtido.')->back();
    }
}
