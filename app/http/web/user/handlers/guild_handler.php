<?php

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\account\models\{guild, user};
use MUCRM\modules\account\support\safe_query;

class guild_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index(responder $res)
    {
        $conta = $this->require_user($res);
        $personagens = safe_query::rows(fn () => $conta->characters()->order_by('slot')->get());
        $guildas = $this->guilds_for($personagens);

        return $this->view('account.guild', compact('conta', 'guildas'))->title('Minha guilda');
    }

    public function update_mark(request $req, responder $res)
    {
        $conta = $this->require_user($res);
        $guildId = (int) $req->input('guild');
        $personagens = safe_query::rows(fn () => $conta->characters()->get());
        $guildas = $this->guilds_for($personagens);

        $permitida = false;

        foreach ($guildas as $item) {
            if ((int) $item->guild === $guildId) {
                $permitida = true;
            }
        }

        if (!$permitida) {
            return $res->error('Essa guilda não é da sua conta.')->back();
        }

        $arquivo = $req->file('marca');

        if (!$arquivo instanceof uploaded_file) {
            return $res->error('Envie uma imagem.')->back();
        }

        $ok = $arquivo->store_as_guild_mark_bmp('guilds', $guildId);

        if (!$ok) {
            return $res->error('Use uma imagem pequena (jpg, png ou bmp).')->back();
        }

        return $res->success('Marca salva.')->to('user.guild');
    }

    private function require_user(responder $res): user
    {
        $conta = auth::user();

        if (!$conta instanceof user) {
            $res->error('Entre na sua conta.')->to('login');
        }

        return $conta;
    }

    private function guilds_for(array $personagens): array
    {
        $ids = [];

        foreach ($personagens as $personagem) {
            $id = (int) $personagem->guild_id;

            if ($id > 0) {
                $ids[$id] = $id;
            }
        }

        if ($ids === []) {
            return [];
        }

        $guildas = safe_query::rows(fn () => guild::query()->get());
        $minhas = [];

        foreach ($guildas as $item) {
            if (isset($ids[(int) $item->guild])) {
                $minhas[] = $item;
            }
        }

        return $minhas;
    }
}
