<?php

namespace MUCRM\modules\roulette\handlers\web;

use MUCRM\engine\date_time\time;
use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\roulette\models\{roulette_prize, roulette_log};
use MUCRM\modules\shop\models\shop_item;
use MUCRM\shared\services\vault\item_hex_service;
use MUCRM\shared\services\vault\vault_service;

class home_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.roulette.active')) {
            res()->error('Plugin desativado')->back('home');
        }
    }

    public function __invoke(request $req, responder $res)
    {
        $prizes = roulette_prize::where('active', 1)
            ->with('proto')
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        $cost     = (int) config('app.plugins.roulette.cost', 5);
        $coinIdx  = (int) config('app.plugins.roulette.coin', 0);
        $coinName = config("user.coins.{$coinIdx}.name", 'Moedas');

        $balance = 0;

        if (auth::check()) {
            $balance = $this->get_coin_balance(auth(), $coinIdx);
        }

        $prizesPayload = $prizes->map(function (roulette_prize $prize) {
            return [
                'id'     => $prize->id,
                'name'   => $prize->name,
                'image'  => $prize->display_image_url(),
                'rarity' => $prize->rarity,
                'type'   => $prize->type,
            ];
        })->get_items();

        return $this->view('Roulette.home', [
            'prizes'        => $prizes,
            'prizesPayload' => $prizesPayload,
            'cost'          => $cost,
            'coinName'      => $coinName,
            'balance'       => $balance,
            'spinUrl'       => to('plugins.roulette.spin'),
        ])->title('Roleta da Sorte');
    }

    public function spin(request $req, responder $res)
    {
        if (!auth::check()) {
            $res->json([
                'sucesso'  => false,
                'mensagem' => 'Você precisa estar logado para girar a roleta.',
            ], 401);
        }


        $account = auth();

        // Status fresco do jogo — evita cache da sessão/site
        $account->unset_relation('memb_stat');

        if ($account->account_is_connected()) {
            $res->json([
                'sucesso'  => false,
                'mensagem' => 'Você precisa estar offline no jogo para usar a roleta.',
            ], 422);
        }

        $rateKey     = 'roulette-spin:' . $account->memb___id . ':' . $req->ip();
        $rateLimiter = new rate_limiter();

        if ($rateLimiter->too_many_attempts($rateKey, 1)) {
            $segundos = $rateLimiter->available_in($rateKey);
            $tempoMsg = $segundos >= 60
                ? floor($segundos / 60) . ' minutos'
                : $segundos . ' segundos';

            $res->json([
                'sucesso'  => false,
                'mensagem' => 'Aguarde ' . $tempoMsg . ' para girar novamente.',
            ], 429);
        }

        $prizes = roulette_prize::where('active', 1)->get();

        if ($prizes->is_empty()) {
            $res->json([
                'sucesso'  => false,
                'mensagem' => 'Nenhum prêmio configurado na roleta.',
            ], 422);
        }

        $cost    = (int) config('app.plugins.roulette.cost', 5);
        $coinIdx = (int) config('app.plugins.roulette.coin', 0);
        $coin    = config('user.coins')[$coinIdx] ?? null;

        if (!$coin) {
            $res->json([
                'sucesso'  => false,
                'mensagem' => 'Configuração de moeda da roleta inválida.',
            ], 500);
        }

        $winner = $this->draw_prize($prizes->get_items());

        if (!$winner) {
            $res->json([
                'sucesso'  => false,
                'mensagem' => 'Falha ao sortear o prêmio.',
            ], 500);
        }

        try {
            $rateLimiter->hit($rateKey, 30);

            $newBalance = 0;

            \DB::transaction(function () use ($coin, $cost, $account, $winner, &$newBalance) {
                $account->unset_relation('memb_stat');

                if ($account->account_is_connected()) {
                    throw new \Exception('Você precisa estar offline no jogo para usar a roleta.');
                }

                if ($coin['table'] == 'CashShopData') {
                    $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
                } elseif ($coin['table'] == 'PcPointData') {
                    $moneyModel = $account->pc_point_data()->lock_for_update()->first();
                } else {
                    $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
                }

                if (!$moneyModel) {
                    throw new \Exception('Você não possui ' . $coin['name'] . ' suficiente.');
                }

                \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                    $account,
                    (int) config('app.plugins.roulette.coin', 0),
                    (int) $cost,
                    (int) $moneyModel->{$coin['column']}
                );

                $column                = $coin['column'];
                $moneyModel->{$column} = (int) $moneyModel->{$column} - $cost;
                $moneyModel->save();

                $this->deliver_prize($winner, $account);

                roulette_log::create([
                    'account_id' => $account->memb___id,
                    'prize_id'   => $winner->id,
                    'prize_name' => $winner->name,
                    'prize_type' => $winner->type,
                    'cost'       => $cost,
                ]);

                $newBalance = (int) $moneyModel->{$column};

                if ($winner->type === 'coin' && (int) $winner->type_coin === (int) config('app.plugins.roulette.coin', 0)) {
                    $newBalance += (int) $winner->quantity;
                }
            });

            $indice = 0;

            foreach ($prizes->get_items() as $i => $p) {
                if ($p->id === $winner->id) {
                    $indice = (int) $i;

                    break;
                }
            }

            if ($winner->is_item()) {
                $winner->load('proto');
            }

            $res->json([
                'sucesso'  => true,
                'prize_id' => $winner->id,
                'indice'   => $indice,
                'nome'     => $winner->name,
                'imagem'   => $winner->display_image_url(),
                'rarity'   => $winner->rarity,
                'tipo'     => $winner->type,
                'balance'  => $newBalance,
            ]);
        } catch (\Exception $e) {
            $res->json([
                'sucesso'  => false,
                'mensagem' => $e->getMessage() ?: 'Erro ao processar o giro.',
            ], 422);
        }
    }

    /**
     * Sorteio por peso (probabilidade relativa). Mesma lógica da roleta PHP pura.
     *
     * @param  roulette_prize[]  $prizes
     */
    protected function draw_prize(array $prizes): ?roulette_prize
    {
        $total = 0.0;

        foreach ($prizes as $prize) {
            $total += (float) $prize->probability;
        }

        if ($total <= 0) {
            return $prizes[array_rand($prizes)] ?? null;
        }

        $rand      = $this->random_float() * $total;
        $acumulado = 0.0;

        foreach ($prizes as $prize) {
            $acumulado += (float) $prize->probability;

            if ($rand < $acumulado) {
                return $prize;
            }
        }

        return $prizes[array_key_last($prizes)] ?? null;
    }

    protected function random_float(): float
    {
        return random_int(0, PHP_INT_MAX) / (PHP_INT_MAX + 1.0);
    }

    protected function deliver_prize(roulette_prize $prize, $account): void
    {
        if ($prize->type === 'coin') {
            $this->credit_coin($prize, $account);
        } elseif ($prize->type === 'vip') {
            $this->credit_vip($prize, $account);
        } elseif ($prize->type === 'item') {
            $this->credit_item($prize, $account);
        }
        // troll / none: não entrega nada
    }

    protected function credit_item(roulette_prize $prize, $account): void
    {
        $proto = shop_item::find($prize->item_proto_id);

        if (!$proto) {
            throw new \Exception('Item do prêmio não encontrado no catálogo do shopping.');
        }

        $baseValidate = [
            'level'       => (int) $prize->item_level,
            'luck'        => (int) $prize->item_luck,
            'skill'       => (int) $prize->item_skill,
            'aditional'   => (int) $prize->item_aditional,
            'item_380'    => (int) $prize->item_380_active,
            'socket_1'    => (int) $prize->socket_1,
            'socket_2'    => (int) $prize->socket_2,
            'socket_3'    => (int) $prize->socket_3,
            'socket_4'    => (int) $prize->socket_4,
            'socket_5'    => (int) $prize->socket_5,
            'harmony'     => (int) $prize->item_harmony_opt,
            'ancient_1'   => ((int) $prize->item_ancient_opt === 1) ? 1 : 0,
            'ancient_2'   => ((int) $prize->item_ancient_opt === 2) ? 1 : 0,
            'excellent_1' => (int) $prize->item_excellent >= 3 ? 1 : 0,
            'excellent_2' => (int) $prize->item_excellent >= 3 ? 1 : 0,
            'excellent_3' => (int) $prize->item_excellent >= 3 ? 1 : 0,
            'excellent_4' => (int) $prize->item_excellent >= 5 ? 1 : 0,
            'excellent_5' => (int) $prize->item_excellent >= 5 ? 1 : 0,
            'excellent_6' => (int) $prize->item_excellent == 6 ? 1 : 0,
        ];

        $itemData = (object) array_merge($proto->to_array(), [
            'aditional' => (int) $prize->item_aditional,
        ], $baseValidate);

        $hex = (new item_hex_service())->generate($itemData, $baseValidate);

        $vault = new vault_service();
        $vault->initialize($account->memb___id);
        $vault->lock_warehouse();

        $width  = max(1, (int) ($proto->x ?? 1));
        $height = max(1, (int) ($proto->y ?? 1));

        if (!$vault->add_item($hex, $width, $height)) {
            throw new \Exception('Não há espaço livre no baú para receber o item. Limpe o baú e tente novamente.');
        }

        if (!$vault->save()) {
            throw new \Exception('Falha ao salvar o item no baú.');
        }
    }

    protected function credit_coin(roulette_prize $prize, $account): void
    {
        $coin = config('user.coins')[$prize->type_coin] ?? null;

        if (!$coin || (int) $prize->quantity <= 0) {
            return;
        }

        if ($coin['table'] == 'CashShopData') {
            $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
        } elseif ($coin['table'] == 'PcPointData') {
            $moneyModel = $account->pc_point_data()->lock_for_update()->first()
                ?: $account->pc_point_data()->create(['AccountID' => $account->memb___id]);
        } else {
            $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
        }

        if (!$moneyModel) {
            throw new \Exception('Conta de destino não encontrada para creditar as moedas.');
        }

        $moneyModel->{$coin['column']} = (int) $moneyModel->{$coin['column']} + (int) $prize->quantity;
        $moneyModel->save();
    }

    protected function credit_vip(roulette_prize $prize, $account): void
    {
        if ((int) $prize->quantity <= 0) {
            return;
        }

        $vip = config('app.vip');

        $accountExpireDate = $account->AccountExpireDate->is_future()
            ? time::parse($account->AccountExpireDate)->add_days((int) $prize->quantity)
            : time::now()->add_days((int) $prize->quantity);

        $account->AccountExpireDate = $accountExpireDate;

        if ((int) $prize->type_vip > 0) {
            $account->{$vip['column']} = (int) $prize->type_vip;
        }

        $account->save();
    }

    protected function get_coin_balance($account, int $coinIdx): int
    {
        $coin = config('user.coins')[$coinIdx] ?? null;

        if (!$coin) {
            return 0;
        }

        if ($coin['table'] == 'CashShopData') {
            $moneyModel = $account->cash_shop_data()->first();
        } elseif ($coin['table'] == 'PcPointData') {
            $moneyModel = $account->pc_point_data()->first();
        } else {
            $moneyModel = $account;
        }

        return $moneyModel ? (int) ($moneyModel->{$coin['column']} ?? 0) : 0;
    }
}
