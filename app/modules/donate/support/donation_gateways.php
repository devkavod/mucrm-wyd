<?php

namespace MUCRM\modules\donate\support;

use MUCRM\modules\donate\support\gateways\contracts\donation_gateway;
use MUCRM\modules\donate\support\gateways\{infinitepay_gateway, mercadopago_gateway};

/**
 * Registro de gateways de doação.
 * Para novo meio (ex.: Stripe): criar a classe em support/gateways e adicionar em drivers().
 */
class donation_gateways
{
    /**
     * Lista canônica — ordem = ordem no admin e no site.
     *
     * @return array<int, class-string<donation_gateway>>
     */
    public static function drivers(): array
    {
        return [
            mercadopago_gateway::class,
            infinitepay_gateway::class,
            // stripe_gateway::class, // futuro
        ];
    }

    /**
     * @return array<int, donation_gateway>
     */
    public static function all(): array
    {
        return array_map(static fn (string $class) => new $class(), self::drivers());
    }

    public static function get(string $code): ?donation_gateway
    {
        foreach (self::all() as $gateway) {
            if ($gateway->code() === $code) {
                return $gateway;
            }
        }

        return null;
    }

    /**
     * Prontos para o jogador (ativo + credencial + implementado).
     *
     * @return array<string, string> código => rótulo
     */
    public static function available(): array
    {
        $gateways = [];

        foreach (self::all() as $gateway) {
            if ($gateway->is_ready()) {
                $gateways[$gateway->code()] = $gateway->label();
            }
        }

        return $gateways;
    }

    /**
     * Labels para finanças / relatórios (todos registrados).
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];

        foreach (self::all() as $gateway) {
            $labels[$gateway->code()] = $gateway->label();
        }

        return $labels;
    }

    public static function enabled(): bool
    {
        return count(self::available()) > 0;
    }

    public static function default(): ?string
    {
        $available = self::available();

        return $available === [] ? null : array_key_first($available);
    }

    public static function is_valid(string $method): bool
    {
        return isset(self::available()[$method]);
    }

    public static function create_checkout(string $method, float $amount, ?string $streamerToken = null): ?string
    {
        $gateway = self::get($method);

        if (!$gateway || !$gateway->is_ready()) {
            return null;
        }

        return $gateway->create_checkout($amount, $streamerToken);
    }
}
