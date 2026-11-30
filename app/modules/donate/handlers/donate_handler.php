<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\donate\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\donate\support\{donation_gateways, promotion_resolver};

class donate_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function index(request $req)
    {
        $ref = strtoupper(trim((string) ($req->ref ?? $req->token ?? '')));

        return $this->view("Donate.home", [
            'promotionTiers'     => promotion_resolver::active_tiers(),
            'promotionsActive'   => (bool) config('user.donation.promotions_active', false),
            'defaultStreamerRef' => $ref,
            'paymentGateways'    => donation_gateways::available(),
            'defaultGateway'     => donation_gateways::default(),
        ])->title('Doações');
    }

    public function store(request $req, responder $res)
    {
        if (!donation_gateways::enabled()) {
            return $res->error('Nenhum meio de pagamento configurado.')->back();
        }

        $method = (string) ($req->payment_method ?: donation_gateways::default());

        if (!donation_gateways::is_valid($method)) {
            return $res->error('Meio de pagamento inválido.')->back();
        }

        $req->check([
            'amount'         => 'required|numeric',
            'streamer_token' => 'nullable|string|max:32',
        ], [
            'amount.required' => 'O campo valor é obrigatório.',
            'amount.numeric'  => 'O campo valor deve ser um número.',
        ]);

        if ($req->amount < 5) {
            return $res->error('O valor da doação deve ser maior que R$ 5,00.')->back();
        }

        if ($req->amount > 10000) {
            return $res->error('O valor máximo de doação é R$ 10.000,00.')->back();
        }

        try {
            $checkoutUrl = donation_gateways::create_checkout(
                $method,
                (float) $req->amount,
                $req->streamer_token ?? null
            );

            if (!is_string($checkoutUrl) || $checkoutUrl === '') {
                return $res->error('Erro ao gerar link de pagamento.')->back();
            }

            $req->with('checkout_url', $checkoutUrl);
            $req->with('mp_url', $checkoutUrl);

            return $res->success('Seu pedido foi gerado, com sucesso')->back();
        } catch (\Exception $e) {
            return $res->error('Erro ao gerar ordem de cobrança.')->back();
        }
    }
}
