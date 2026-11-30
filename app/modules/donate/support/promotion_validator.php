<?php

namespace MUCRM\modules\donate\support;

use MUCRM\modules\donate\models\donation_promotion;

class promotion_validator
{
    /**
     * Valida faixa e checa sobreposição com faixas existentes.
     *
     * @return string|null Mensagem de erro ou null se válido.
     */
    public static function validate_range(float $min, float $max, float $multiplier, ?string $ignoreId = null): ?string
    {
        if ($min < 0 || $max < 0) {
            return 'Os valores mínimo e máximo devem ser positivos.';
        }

        if ($min > $max) {
            return 'O valor mínimo deve ser menor ou igual ao máximo.';
        }

        if ($multiplier <= 0) {
            return 'O multiplicador deve ser maior que zero.';
        }

        $query = donation_promotion::query()
            ->where('min_amount', '<=', $max)
            ->where('max_amount', '>=', $min);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            return 'Esta faixa se sobrepõe a outra faixa já cadastrada.';
        }

        return null;
    }

    public static function money(float $value): string
    {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }
}
