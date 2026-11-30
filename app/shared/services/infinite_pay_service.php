<?php

namespace MUCRM\shared\services;

use DB;
use MUCRM\engine\http\http;
use MUCRM\engine\support\log;
use MUCRM\engine\support\request;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\donate\support\donation_fulfillment_service;
use MUCRM\modules\streamer\support\commission_service;

/**
 * Checkout InfinitePay para doações.
 * Webhook não é assinado: toda notificação passa por /payment_check antes de liberar.
 */
class infinite_pay_service
{
    private const BASE_URL = 'https://api.checkout.infinitepay.io';

    private const MIN_AMOUNT_CENTS = 100;

    /**
     * @return string|null URL do checkout
     */
    public function create_order(float $price, ?string $streamerToken = null): ?string
    {
        return DB::transaction(function () use ($price, $streamerToken) {
            try {
                $streamer = commission_service::resolve_active_by_token($streamerToken);

                $order = account()->donations()->create([
                    'account'             => auth()->memb___id,
                    'price'               => $price,
                    'institution'         => 'infinitepay',
                    'external_reference'  => null,
                    'payment_id'          => null,
                    'status'              => 'pending',
                    'coin_id'             => config('user.donation.coin'),
                    'streamer_token'      => $streamer?->token,
                    'streamer_id'         => $streamer?->id,
                    'streamer_percentage' => null,
                    'streamer_commission' => null,
                ]);

                $orderNsu = 'DONATION_' . $order->id;

                $order->update([
                    'infinitepay_order_nsu' => $orderNsu,
                    'external_reference'    => $orderNsu,
                ]);

                $checkout = $this->create_link($orderNsu, $price, $order);

                if ($checkout['slug'] !== null) {
                    $order->update(['infinitepay_slug' => $checkout['slug']]);
                }

                $this->record('checkout criado', [
                    'order_id'  => (string) $order->id,
                    'order_nsu' => $orderNsu,
                    'slug'      => $checkout['slug'],
                    'url'       => $checkout['url'],
                ]);

                return $checkout['url'];
            } catch (\Throwable $e) {
                $this->record('checkout falhou', ['erro' => $e->getMessage()]);
                log::error('Erro ao gerar cobrança InfinitePay: ' . $e->getMessage());

                return null;
            }
        });
    }

    /**
     * Confirma na API e libera a doação. Idempotente.
     */
    public function confirm(
        ?string $orderNsu,
        ?string $slug,
        ?string $transactionNsu,
        ?string $receiptUrl = null,
        ?array $items = null
    ): bool {
        if (!$orderNsu || !$slug || !$transactionNsu) {
            $this->record('confirmação incompleta', [
                'order_nsu'       => $orderNsu,
                'slug'            => $slug,
                'transaction_nsu' => $transactionNsu,
            ]);

            return false;
        }

        $order = $this->find_order($orderNsu, $items);

        if (!$order) {
            $this->record('pedido não encontrado', [
                'order_nsu' => $orderNsu,
                'slug'      => $slug,
            ]);

            return false;
        }

        $check = http::with_headers([
            'Accept'    => 'application/json',
            'X-Api-Key' => $this->api_key(),
        ])->post(self::BASE_URL . '/payment_check', [
            'handle'          => $this->handle(),
            'order_nsu'       => $orderNsu,
            'transaction_nsu' => $transactionNsu,
            'slug'            => $slug,
        ]);

        $this->record('payment_check', [
            'order_nsu' => $orderNsu,
            'status'    => $check->status(),
            'body'      => $check->json() ?: $check->body(),
        ]);

        if ($check->failed()) {
            throw new \RuntimeException(
                'InfinitePay payment_check falhou: ' . $check->status() . ' ' . $check->body()
            );
        }

        if (!$check->json('success') || !$check->json('paid')) {
            return false;
        }

        // amount = valor original em centavos; paid_amount pode incluir juros.
        if ((int) $check->json('amount') < $this->to_cents((float) $order->price)) {
            $this->record('valor menor que o pedido', [
                'order_nsu' => $orderNsu,
                'expected'  => $order->price,
                'amount'    => $check->json('amount'),
            ]);

            return false;
        }

        return DB::transaction(function () use ($order, $slug, $transactionNsu, $receiptUrl) {
            $locked = donation::query()
                ->where('id', $order->id)
                ->lock_for_update()
                ->first();

            if (!$locked || $locked->status !== 'pending') {
                return false;
            }

            return donation_fulfillment_service::approve($locked, [
                'payment_id'                   => $transactionNsu,
                'infinitepay_slug'             => $slug,
                'infinitepay_transaction_nsu'  => $transactionNsu,
                'infinitepay_receipt_url'      => $receiptUrl ? mb_substr($receiptUrl, 0, 500) : null,
            ]);
        });
    }

    public function handle_webhook(request $request): never
    {
        $this->record('webhook recebido', [
            'body' => $request->all(),
        ]);

        try {
            $items = $request->input('items');
            $this->confirm(
                $request->input('order_nsu'),
                $request->input('invoice_slug') ?? $request->input('slug'),
                $request->input('transaction_nsu'),
                $request->input('receipt_url'),
                is_array($items) ? $items : null
            );
        } catch (\Throwable $e) {
            $this->record('webhook erro', ['erro' => $e->getMessage()]);
            log::error('Webhook InfinitePay: ' . $e->getMessage());
            res()->json(['error' => 'retry'], 400);
        }

        res()->json(['status' => 'received']);
    }

    public function handle_return(request $request): never
    {
        $this->record('retorno recebido', [
            'body' => $request->all(),
        ]);

        try {
            $this->confirm(
                $request->input('order_nsu'),
                $request->input('slug') ?? $request->input('invoice_slug'),
                $request->input('transaction_nsu'),
                $request->input('receipt_url')
            );
        } catch (\Throwable $e) {
            $this->record('retorno sem confirmação', ['erro' => $e->getMessage()]);
        }

        res()->success('Pagamento recebido. Se os créditos ainda não aparecerem, aguarde alguns instantes.')
            ->to('plugin.donate');
    }

    /**
     * @return array{url: string, slug: ?string}
     */
    private function create_link(string $orderNsu, float $amount, donation $order): array
    {
        $cents = $this->to_cents($amount);

        if ($cents < self::MIN_AMOUNT_CENTS) {
            throw new \RuntimeException('O valor mínimo para pagamento na InfinitePay é R$ 1,00.');
        }

        $parts     = explode(' ', trim((string) auth()->memb_name), 2);
        $firstName = $parts[0] ?: (string) auth()->memb___id;
        $lastName  = (isset($parts[1]) && trim($parts[1]) !== '')
            ? trim($parts[1])
            : (string) config('app.server.name');

        $body = [
            'handle'    => $this->handle(),
            'order_nsu' => $orderNsu,
            'items'     => [[
                'quantity'          => 1,
                'price'             => $cents,
                'description'       => mb_substr('Doação #' . $order->id, 0, 255),
                'product_reference' => $orderNsu,
            ]],
            'redirect_url' => $this->https_url((string) to('plugin.donate.infinitepay.return')),
            'webhook_url'  => $this->https_url((string) to('plugin.donate.infinitepay.webhook')),
            'customer'     => [
                'name'  => trim($firstName . ' ' . $lastName),
                'email' => (string) auth()->mail_addr,
            ],
        ];

        $request = http::with_headers([
            'Accept'    => 'application/json',
            'X-Api-Key' => $this->api_key(),
        ]);

        $this->record('link enviado', [
            'order_nsu'    => $orderNsu,
            'webhook_url'  => $body['webhook_url'],
            'redirect_url' => $body['redirect_url'],
        ]);

        $response = $request->post(self::BASE_URL . '/links', $body);

        if ($response->failed()) {
            $this->record('link recusado', [
                'order_nsu' => $orderNsu,
                'status'    => $response->status(),
                'body'      => $response->body(),
            ]);

            throw new \RuntimeException('Não foi possível gerar o link de pagamento InfinitePay.');
        }

        $payload = $response->json();
        $url = is_array($payload)
            ? ($payload['url'] ?? $payload['link'] ?? $payload['checkout_url'] ?? null)
            : null;

        if (!is_string($url) || $url === '') {
            throw new \RuntimeException('Resposta InfinitePay sem URL de checkout.');
        }

        return [
            'url'  => $url,
            'slug' => $this->slug_from_checkout(is_array($payload) ? $payload : [], $url),
        ];
    }

    private function find_order(string $orderNsu, ?array $items): ?donation
    {
        $candidates = [$orderNsu];

        if (preg_match('/^DONATION_(.+)$/', $orderNsu, $match)) {
            $candidates[] = $match[1];
        }

        $first = $items[0] ?? null;
        $reference = is_array($first) ? ($first['product_reference'] ?? null) : null;

        if (is_string($reference) && $reference !== '') {
            $candidates[] = $reference;
            if (preg_match('/^DONATION_(.+)$/', $reference, $refMatch)) {
                $candidates[] = $refMatch[1];
            }
        }

        foreach (array_unique($candidates) as $candidate) {
            if ($candidate === '' || $candidate === null) {
                continue;
            }

            $order = donation::query()->where('infinitepay_order_nsu', $candidate)->first()
                ?? donation::query()->where('external_reference', $candidate)->first()
                ?? donation::query()->where('id', $candidate)->first();

            if ($order) {
                return $order;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function slug_from_checkout(array $payload, string $url): ?string
    {
        foreach (['slug', 'invoice_slug'] as $key) {
            $value = $payload[$key] ?? null;
            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
        $slug = $path === '' ? '' : basename($path);

        return $slug !== '' ? $slug : null;
    }

    private function handle(): string
    {
        $handle = ltrim((string) config('user.donation.infinitepay_handle', ''), '$');

        if ($handle === '') {
            throw new \RuntimeException('InfinitePay handle não configurado (user.donation.infinitepay_handle).');
        }

        return $handle;
    }

    private function api_key(): string
    {
        $apiKey = trim((string) config('user.donation.infinitepay_api_key', ''));

        if ($apiKey === '') {
            throw new \RuntimeException('InfinitePay API Key não configurada (user.donation.infinitepay_api_key).');
        }

        return $apiKey;
    }

    private function to_cents(float $amount): int
    {
        return (int) round($amount * 100);
    }

    private function https_url(string $url): string
    {
        return str_replace('http://', 'https://', $url);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function record(string $event, array $context = []): void
    {
        $line = json_encode([
            'at'      => date('Y-m-d H:i:s'),
            'event'   => $event,
            'context' => $context,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $dir = storage_path('logs');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        if (is_string($line)) {
            @file_put_contents($dir . '/infinitepay.log', $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        log::info('[InfinitePay] ' . $event, $context);
    }
}
