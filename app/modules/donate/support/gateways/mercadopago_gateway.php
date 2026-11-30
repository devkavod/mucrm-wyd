<?php

namespace MUCRM\modules\donate\support\gateways;

use MUCRM\modules\donate\support\gateways\contracts\donation_gateway;
use MUCRM\shared\services\mercado_pago_service;

class mercadopago_gateway implements donation_gateway
{
    public function code(): string
    {
        return 'mercadopago';
    }

    public function label(): string
    {
        return 'Mercado Pago';
    }

    public function description(): string
    {
        return 'Checkout Preference + webhook IPN';
    }

    public function implemented(): bool
    {
        return true;
    }

    public function is_active(): bool
    {
        return $this->flag('mercadopago_active', true);
    }

    public function is_configured(): bool
    {
        return trim((string) config('user.donation.mp_token', '')) !== '';
    }

    public function is_ready(): bool
    {
        return $this->implemented() && $this->is_active() && $this->is_configured();
    }

    public function credential_fields(): array
    {
        return [
            [
                'model'       => 'mp_token',
                'label'       => 'Production Access Token',
                'placeholder' => 'APP_USR-...',
            ],
        ];
    }

    public function active_field(): string
    {
        return 'mercadopago_active';
    }

    public function validate_save(array $input, bool $wantActive): ?string
    {
        if ($wantActive && trim((string) ($input['mp_token'] ?? '')) === '') {
            return 'Informe o Access Token do Mercado Pago para ativá-lo.';
        }

        return null;
    }

    public function config_payload(array $input, bool $wantActive): array
    {
        return [
            'user.donation.mercadopago_active' => $wantActive,
            'user.donation.mp_token'           => trim((string) ($input['mp_token'] ?? '')),
        ];
    }

    public function create_checkout(float $amount, ?string $streamerToken = null): ?string
    {
        $preference = (new mercado_pago_service())->create_order($amount, $this->code(), $streamerToken);

        if (!$preference) {
            return null;
        }

        $url = $preference->init_point ?? $preference->sandbox_init_point ?? null;

        return is_string($url) && $url !== '' ? $url : null;
    }

    private function flag(string $key, bool $default): bool
    {
        $value = config('user.donation.' . $key, $default);

        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            return in_array(strtolower($value), ['1', 'true', 'yes', 'on'], true);
        }

        return (bool) $value;
    }
}
