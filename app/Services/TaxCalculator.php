<?php

namespace App\Services;

class TaxCalculator
{
    /**
     * Calcula IGV (Perú) soportando montos con/sin impuesto y escenarios exonerados.
     *
     * @param float $amount       Monto de entrada (total con IGV o subtotal sin IGV según $taxIncluded)
     * @param bool  $taxable      Indica si aplica IGV (ej. Amazonía / exonerados)
     * @param float $taxRate      Porcentaje de IGV, default 18
     * @param bool  $taxIncluded  true si $amount ya incluye IGV, false si es monto base sin IGV
     *
     * @return array{subtotal:float,tax:float,total:float,tax_rate:float}
     */
    public static function calculate(
        float $amount,
        bool $taxable,
        float $taxRate = 18,
        bool $taxIncluded = true
    ): array {
        if (! $taxable) {
            $subtotal = round($amount, 2);

            return [
                'subtotal' => $subtotal,
                'tax' => 0.00,
                'total' => $subtotal,
                'tax_rate' => 0.0,
            ];
        }

        if ($taxIncluded) {
            $subtotal = round($amount / (1 + $taxRate / 100), 2);
            $tax = round($amount - $subtotal, 2);
            $total = round($amount, 2);
        } else {
            $subtotal = round($amount, 2);
            $tax = round($subtotal * ($taxRate / 100), 2);
            $total = round($subtotal + $tax, 2);
        }

        return [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'tax_rate' => $taxRate,
        ];
    }
}
