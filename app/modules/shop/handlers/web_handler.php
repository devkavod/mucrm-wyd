<?php

namespace MUCRM\modules\shop\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\mail;
use MUCRM\modules\account\support\safe_query;
use MUCRM\modules\shop\models\donate_shops;

class web_handler extends handler
{
    protected string $layout = '_layouts.app';

    public function index()
    {
        $conta = auth::user();
        $secoes = [];

        foreach (donate_shops::list() as $numero => $loja) {
            $classe = $loja['model'];

            $secoes[] = [
                'numero' => $numero,
                'titulo' => $loja['title'],
                'itens' => safe_query::rows(fn () => $classe::query()->order_by('id')->get()),
            ];
        }

        return $this->view('shop', compact('conta', 'secoes'))->title('Loja');
    }

    public function buy(request $req, responder $res)
    {
        $conta = auth::user();

        if (!$conta) {
            return $res->error('Entre na sua conta para comprar.')->to('login');
        }

        $lojas = donate_shops::list();
        $numero = (int) $req->input('loja');

        if (!isset($lojas[$numero])) {
            return $res->error('Loja inválida.')->back();
        }

        $classe = $lojas[$numero]['model'];
        $item = safe_query::one(fn () => $classe::query()->where('id', (int) $req->input('id'))->first());

        if (!$item) {
            return $res->error('Item não encontrado.')->back();
        }

        $preco = (int) $item->value;
        $estoque = (int) $item->estoque;

        if ($estoque === 0) {
            return $res->error('Item sem estoque.')->back();
        }

        if ((int) $conta->donate < $preco) {
            return $res->error('Doação insuficiente.')->back();
        }

        try {
            mail::create([
                'delivered' => 0,
                'account' => $conta->username,
                'index' => (int) $item->index,
                'effect1' => 0,
                'affect1' => 0,
                'effect2' => 0,
                'affect2' => 0,
                'effect3' => 0,
                'affect3' => 0,
            ]);

            $conta->set_attribute('donate', (int) $conta->donate - $preco);
            $conta->save();

            if ($estoque < 255) {
                $item->set_attribute('estoque', $estoque - 1);
                $item->save();
            }
        } catch (\Throwable $e) {
            return $res->error('Não foi possível enviar o item.')->back();
        }

        return $res->success('Item enviado para o correio do jogo.')->to('shop');
    }
}
