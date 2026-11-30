<?php

namespace MUCRM\modules\donate\support\gateways;

use MUCRM\modules\donate\support\gateways\contracts\donation_gateway;
use MUCRM\shared\services\infinite_pay_service;

class infinitepay_gateway implements donation_gateway
{
    public function code(): string
    {
        return 'infinitepay';
    }

    public function label(): string
    {
        return 'InfinitePay';
    }

    public function description(): string
    {
        return 'Checkout link + payment_check';
    }

    public function implemented(): bool
    {
        return true;
    }

    public function is_active(): bool
    {
        return $this->flag('infinitepay_active', false);
    }

    public function is_configured(): bool
    {
        return trim((string) config('user.donation.infinitepay_handle', '')) !== ''
            && trim((string) config('user.donation.infinitepay_api_key', '')) !== '';
    }

    public function is_ready(): bool
    {
        return $this->implemented() && $this->is_active() && $this->is_configured();
    }

    public function credential_fields(): array
    {
        return [
            [
                'model'       => 'infinitepay_handle',
                'label'       => 'Handle (sem $)',
                'placeholder' => 'minhaloja',
            ],
            [
                'model'       => 'infinitepay_api_key',
                'label'       => 'API Key',
                'placeholder' => 'Sua API Key InfinitePay',
            ],
        ];
    }

    public function active_field(): string
    {
        return 'infinitepay_active';
    }

    public function validate_save(array $input, bool $wantActive): ?string
    {
        $handle = ltrim(trim((string) ($input['infinitepay_handle'] ?? '')), '$');
        $apiKey = trim((string) ($input['infinitepay_api_key'] ?? ''));

        if ($wantActive && $handle === '') {
            return 'Informe o handle da InfinitePay para ativá-la.';
        }

        if ($wantActive && $apiKey === '') {
            return 'Informe a API Key da InfinitePay para ativá-la.';
        }

        return null;
    }

    public function config_payload(array $input, bool $wantActive): array
    {
        return [
            'user.donation.infinitepay_active'  => $wantActive,
            'user.donation.infinitepay_handle'  => ltrim(trim((string) ($input['infinitepay_handle'] ?? '')), '$'),
            'user.donation.infinitepay_api_key' => trim((string) ($input['infinitepay_api_key'] ?? '')),
        ];
    }

    public function create_checkout(float $amount, ?string $streamerToken = null): ?string
    {
        return (new infinite_pay_service())->create_order($amount, $streamerToken);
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
