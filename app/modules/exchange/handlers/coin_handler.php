<?php

/**
 * ============================================================================
 * MUCRM Ecosystem - Official Plugin
 * ============================================================================
 * * @package    App\exchange
 * @author     MUCRM Team
 * @copyright  Todos os direitos reservados.
 * @link       https://mucrm.com.br/docs
 * * ============================================================================
 */

namespace MUCRM\modules\exchange\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

class coin_handler extends handler
{
    protected string $layout = "_layouts.app";

    public $config_exchange;

    public $config_coins;

    public function __construct()
    {
        if (!config('user.exchange.active')) {
            res()->back('user.panel');
        }

        $this->config_exchange = config('user.exchange');
        $this->config_coins    = config('user.coins');
    }

    public function index()
    {
        $info                 = $this->config_exchange;
        $config_coin_discount = $this->config_coins[$this->config_exchange['coin_discount']];
        $config_coin_receive  = $this->config_coins[$this->config_exchange['coin_receive']];

        return $this->view("Exchange.coin", compact('info', 'config_coin_discount', 'config_coin_receive'))
            ->title('Troca de Moedas');
    }

    public function trade(request $req, responder $res)
    {
        $req->check([
            'quantity' => 'required|integer|min:1',
        ], [
            'quantity.required' => 'O campo precisa ser preenchido.',
            'quantity.integer'  => 'A quantidade precisa ser um número inteiro.',
            'quantity.min'      => 'A quantidade mínima para troca é 1.',
        ]);

        if ($req->input('quantity') <= 0) {
            return $res->error('A quantidade precisa ser maior que 0.')->back();
        }

        $info                 = $this->config_exchange;
        $config_coin_discount = $this->config_coins[$info['coin_discount']];
        $config_coin_receive  = $this->config_coins[$info['coin_receive']];

        if ($info['coin_discount'] === $info['coin_receive']) {
            return $res->error('Configuração incompleta ou idêntica.')->back();
        }

        $quantity_to_trade = (int) $req->input('quantity');
        $total_discount    = $info['quantity_remove'] * $quantity_to_trade;
        $total_receive     = $info['quantity_receive'] * $quantity_to_trade;

        $user = account();

        try {
            \DB::transaction(function () use ($user, $info, $config_coin_discount, $config_coin_receive, $total_discount, $total_receive) {

                if ($config_coin_discount['table'] === "CashShopData") {
                    $userDiscount = $user->cash_shop_data()->lock_for_update()->first();
                } elseif ($config_coin_discount['table'] === "PcPointData") {
                    $userDiscount = $user->pc_point_data()->lock_for_update()->first();
                } else {
                    $userDiscount = get_class($user)::where('memb___id', $user->memb___id)->lock_for_update()->first();
                }

                if (!$userDiscount) {
                    throw new \Exception('Você não possui ' . $total_discount . ' ' . $config_coin_discount['name'] . ' para realizar essa troca.');
                }

                \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                    $user,
                    (int) $info['coin_discount'],
                    (int) $total_discount,
                    (int) $userDiscount->{$config_coin_discount['column']}
                );

                if ($config_coin_receive['table'] === "CashShopData") {
                    $userReceive = $user->cash_shop_data()->lock_for_update()->first()
                        ?: $user->cash_shop_data()->create(['AccountID' => $user->memb___id]);
                } elseif ($config_coin_receive['table'] === "PcPointData") {
                    $userReceive = $user->pc_point_data()->lock_for_update()->first()
                        ?: $user->pc_point_data()->create(['AccountID' => $user->memb___id]);
                } else {
                    $userReceive = get_class($user)::where('memb___id', $user->memb___id)->lock_for_update()->first();
                }

                $userDiscount->{$config_coin_discount['column']} -= $total_discount;
                $userDiscount->save();

                if ($config_coin_discount['table'] === $config_coin_receive['table']) {
                    $userReceive = $userDiscount;
                }

                $userReceive->{$config_coin_receive['column']} += $total_receive;
                $userReceive->save();
            });

            $msgSuccess = 'Troca realizada com sucesso! Você recebeu ' . $total_receive . ' ' . $config_coin_receive['name'] . '.';

            return $res->success($msgSuccess)->back();

        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }
}
