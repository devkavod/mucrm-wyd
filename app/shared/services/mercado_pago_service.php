<?php

namespace MUCRM\shared\services;

use DB;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;
use MUCRM\engine\support\log;
use MUCRM\engine\support\request;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\donate\support\donation_fulfillment_service;
use MUCRM\modules\streamer\support\commission_service;

/**
 * Integração Mercado Pago (checkout + webhook IPN).
 * A liberação (moedas / streamer / brindes) passa por donation_fulfillment_service.
 */
class mercado_pago_service
{
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(config('user.donation.mp_token'));
    }

    /**
     * @param float $price Valor da doação em BRL.
     * @param string $institution Instituição/gateway.
     * @param string|null $streamerToken Token de indicação opcional.
     */
    public function create_order(float $price, string $institution, ?string $streamerToken = null)
    {
        return DB::transaction(function () use ($price, $institution, $streamerToken) {
            try {
                $streamer = commission_service::resolve_active_by_token($streamerToken);

                $payload = [
                    'account'             => auth()->memb___id,
                    'price'               => $price,
                    'institution'         => $institution,
                    'external_reference'  => null,
                    'payment_id'          => null,
                    'status'              => 'pending',
                    'coin_id'             => config('user.donation.coin'),
                    'streamer_token'      => $streamer?->token,
                    'streamer_id'         => $streamer?->id,
                    'streamer_percentage' => null,
                    'streamer_commission' => null,
                ];

                $newPayment = account()->donations()->create($payload);

                $client    = new PreferenceClient();
                $parts     = explode(' ', trim(auth()->memb_name), 2);
                $firstName = $parts[0];
                $lastName  = (isset($parts[1]) && trim($parts[1]) !== '') ? trim($parts[1]) : config('app.server.name');

                $preferenceRequest = [
                    'items' => [
                        [
                            'id'          => "DONATE-{$newPayment->id}",
                            'title'       => "Doação",
                            'description' => "Doação",
                            'quantity'    => 1,
                            'unit_price'  => $price,
                            'currency_id' => 'BRL',
                        ],
                    ],
                    'payer' => [
                        'first_name' => $firstName,
                        'last_name'  => $lastName,
                        'email'      => auth()->mail_addr,
                    ],
                    'back_urls' => [
                        'success' => str_replace('http://', 'https://', (string) to('home')),
                        'failure' => str_replace('http://', 'https://', (string) to('home')),
                        'pending' => str_replace('http://', 'https://', (string) to('home')),
                    ],
                    'notification_url'   => str_replace('http://', 'https://', (string) to('plugin.donate.webhook')),
                    'auto_return'        => 'approved',
                    'external_reference' => (string) $newPayment->id,
                ];

                $preference = $client->create($preferenceRequest);

                $newPayment->update([
                    'external_reference' => $preference->id,
                ]);

                return $preference;
            } catch (\Exception $e) {
                log::error('Erro ao gerar cobrança MP: ' . $e->getMessage());

                if (method_exists($e, 'getApiResponse')) {
                    log::error('Detalhes da API MP:', (array) $e->getApiResponse()->getContent());
                }

                return null;
            }
        });
    }

    public function handle_webhook(request $request): never
    {
        $paymentId = $request->input('data.id') ?? $request->input('id');

        if ($paymentId && ($request->input('type') === 'payment' || $request->input('topic') === 'payment' || !$request->input('type'))) {
            try {
                $client  = new PaymentClient();
                $payment = $client->get($paymentId);

                if ($payment && $payment->status === 'approved' && $payment->external_reference) {
                    DB::transaction(function () use ($payment, $paymentId) {
                        $order = donation::query()
                            ->where('id', $payment->external_reference)
                            ->lock_for_update()
                            ->first();

                        if (!$order || $order->status !== 'pending') {
                            return;
                        }

                        donation_fulfillment_service::approve($order, [
                            'payment_id' => $paymentId,
                        ]);
                    });
                }
            } catch (\Exception $e) {
                log::error('Webhook MP Erro: ' . $e->getMessage());
            }
        }

        res()->json(['status' => 'received']);
    }
}
