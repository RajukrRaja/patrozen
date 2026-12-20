<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

final class InvoiceTotals
{
    public static function calculate(array $items): array
    {
        $subtotal = $discountTotal = $taxTotal = 0;
        $lines = [];

        foreach ($items as $index => $item) {
            $quantity = (int) $item['quantity'];
            $unit = (int) round((float) $item['unit_price'] * 100);
            $discount = (int) round((float) ($item['discount_amount'] ?? 0) * 100);
            $rate = (int) round((float) ($item['tax_rate'] ?? 0) * 100);
            $base = $quantity * $unit;

            if ($discount > $base) {
                throw ValidationException::withMessages([
                    "items.$index.discount_amount" => 'Discount cannot exceed the line subtotal.',
                ]);
            }

            if ($base > 99999999999999) {
                throw ValidationException::withMessages(['items' => 'Line subtotal exceeds the supported amount.']);
            }

            $taxable = $base - $discount;
            $tax = intdiv($taxable * $rate + 5000, 10000);
            $subtotal += $base;
            $discountTotal += $discount;
            $taxTotal += $tax;

            $lines[] = [
                'description' => $item['description'],
                'sku' => $item['sku'] ?? null,
                'quantity' => $quantity,
                'unit_price' => self::decimal($unit),
                'discount_amount' => self::decimal($discount),
                'tax_rate' => self::decimal($rate),
                'tax_amount' => self::decimal($tax),
                'line_total' => self::decimal($taxable + $tax),
            ];
        }

        $total = $subtotal - $discountTotal + $taxTotal;
        if (max($subtotal, $discountTotal, $taxTotal, $total) > 99999999999999) {
            throw ValidationException::withMessages(['items' => 'Invoice exceeds the supported amount.']);
        }

        return [
            'items' => $lines,
            'subtotal' => self::decimal($subtotal),
            'discount_amount' => self::decimal($discountTotal),
            'tax_amount' => self::decimal($taxTotal),
            'total' => self::decimal($total),
        ];
    }

    private static function decimal(int $amount): string
    {
        return sprintf('%d.%02d', intdiv($amount, 100), $amount % 100);
    }
}
