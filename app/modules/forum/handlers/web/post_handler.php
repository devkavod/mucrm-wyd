<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_category, forum_topic};
use MUCRM\modules\forum\support\{forum_errors, forum_html, forum_permission_service, forum_service};

class post_handler extends handler
{
    public function store(request $req, responder $res, forum_topic $topic)
    {
        forum_service::ensure_seeded();

        $account  = (string) auth()->memb___id;
        $category = $topic->category ?? forum_category::find($topic->category_id);

        if (!$category || !forum_permission_service::can_reply($category, $account)) {
            return $res->error('Sem permissão para responder.')->back();
        }

        if ((int) $topic->is_locked === 1) {
            return $res->error('Este tópico está trancado.')->back();
        }

        $data = $req->check([
            'body' => 'required|string|min:1',
        ]);

        $body = forum_html::sanitize($data['body'] ?? '');
        if (trim(strip_tags($body)) === '') {
            return $res->error('A resposta não pode estar vazia.')->back();
        }

        try {
            forum_service::reply($account, $topic, $body);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'reply'))->back();
        }

        return $res->success('Resposta publicada.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }
}
