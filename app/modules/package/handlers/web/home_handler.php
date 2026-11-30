<?php

namespace MUCRM\modules\package\handlers\web;

use MUCRM\engine\date_time\time;
use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\package\models\package;

class home_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.packages')) {
            res()->error('Plugin desativado')->back('home');
        }
    }

    public function __invoke(request $req, responder $res)
    {
        $req->check([
            "search" => "nullable|string",
            "type"   => "nullable|string|in:vip,gold,combo",
        ]);

        $search = $req->input("search");
        $type   = $req->input("type");

        $packages = package::query()->where("active", 1);

        if ($search) {
            $packages->where("title", "like", "%{$search}%");
        }

        if ($type) {
            $packages->where("type", $type);
        }

        $packages = $packages->paginate(12);

        return $this->view('package.home', compact('packages'))->title('Loja de Pacotes e VIPs');
    }

    public function buy(request $req, responder $res, package $package)
    {
        if (!auth::check()) {
            return $res->error('Você precisa estar logado para adquirir este pacote.')->to("shoppings");
        }

        $account     = auth();
        $rasLimitKey = "buy-package-limit:" . $account->memb___id . ':' . $req->ip();
        $rateLimiter = new rate_limiter();

        if ($rateLimiter->too_many_attempts($rasLimitKey, 1)) {
            $segundos = $rateLimiter->available_in($rasLimitKey);
            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . ' ' . 'minutos' : $segundos . ' ' . 'segundos';

            return $res->error('Aguarde ' . $tempoMsg . ' para tentar comprar novamente.')->back();
        }

        if (!$package->active) {
            return $res->back("home");
        }

        $coin = config('user.coins')[$package->coin_discount] ?? null;

        if (!$coin) {
            return $res->error('A configuração de moeda do pacote é inválida.')->back();
        }

        if (($package->type == "vip" || $package->type == "combo") && ($account->account_plan() > 0 && $account->account_plan() != $package->type_vip)) {
            return $res->error('Você não tem uma conta VIP válida para adquirir este pacote.')->back();
        }

        try {
            $rateLimiter->hit($rasLimitKey);

            \DB::transaction(function () use ($coin, $package, $account) {
                if ($coin["table"] == "CashShopData") {
                    $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
                } elseif ($coin["table"] == "PcPointData") {
                    $moneyModel = $account->pc_point_data()->lock_for_update()->first();
                } else {
                    $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
                }

                if (!$moneyModel) {
                    throw new \Exception('Você não possui ' . $coin['name'] . ' suficiente.');
                }

                \MUCRM\shared\services\coins\coin_wallet_service::assert_spendable(
                    $account,
                    (int) $package->coin_discount,
                    (int) $package->price,
                    (int) $moneyModel->{$coin['column']}
                );

                $column                = $coin['column'];
                $moneyModel->{$column} = (int) $moneyModel->{$column} - (int) $package->price;
                $moneyModel->save();

                if ($package->type == "vip") {
                    $this->update_vipAccount($package, $account);
                } elseif ($package->type == "combo") {
                    $this->update_vipAccount($package, $account);
                    $this->update_coinAccount($package, $account);
                } elseif ($package->type == "gold") {
                    $this->update_coinAccount($package, $account);
                }
            });

            return $res->success('Pacote ' . $package->title . ' adquirido com sucesso!')->back();
        } catch (\Exception $e) {

            $errorMsg = $e->getMessage() ?: 'Ocorreu um erro ao processar sua compra.';

            return $res->error($errorMsg)->back();
        }
    }

    public function update_vipAccount(package $package, $account)
    {
        $vip = config('app.vip');

        $accountExpireDate = $account->AccountExpireDate->is_future()
            ? time::parse($account->AccountExpireDate)->add_days($package->quantity_vip)
            : time::now()->add_days($package->quantity_vip);

        $account->AccountExpireDate = $accountExpireDate;
        $account->{$vip['column']}  = $package->type_vip;
        $account->save();
    }

    public function update_coinAccount(package $package, $account)
    {
        $coin = config('user.coins')[$package->type_coin];

        if ($coin["table"] == "CashShopData") {
            $moneyModel = $account->cash_shop_data()->lock_for_update()->first();
        } elseif ($coin["table"] == "PcPointData") {
            $moneyModel = $account->pc_point_data()->lock_for_update()->first()
                ?: $account->pc_point_data()->create(['AccountID' => $account->memb___id]);
        } else {
            $moneyModel = get_class($account)::where('memb___id', $account->memb___id)->lock_for_update()->first();
        }

        if (!$moneyModel) {
            throw new \Exception('Conta de destino não encontrada para creditar as moedas.');
        }

        $moneyModel->{$coin['column']} += $package->quantity_coin;
        $moneyModel->save();
    }
}
