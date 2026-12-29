<?php

namespace App\Services;

use Illuminate\Support\Collection;

class PricingService
{
    public const TAX_RATE = 0.10;

    public const FLAT_SHIPPING_CENTS = 500;

    public const FREE_SHIPPING_THRESHOLD_CENTS = 10000; // $100.00

    /**
     * Calculate exact order pricing in both cents and dollars from cart items.
     *
     * @param  Collection<int, mixed>  $cartItems
     * @return array{
     *     subtotal_cents: int,
     *     shipping_cents: int,
     *     tax_cents: int,
     *     total_cents: int,
     *     subtotal: float,
     *     shipping: float,
     *     tax: float,
     *     total: float,
     *     free_shipping_threshold: float,
     *     amount_to_free_shipping: float
     * }
     */
    public static function calculateCartTotals(Collection $cartItems): array
    {
        $subtotalCents = (int) $cartItems->sum(function ($item): int {
            $price = (int) ($item->product?->price ?? 0);

            return $price * (int) $item->quantity;
        });

        $shippingCents = $subtotalCents === 0 || $subtotalCents >= self::FREE_SHIPPING_THRESHOLD_CENTS
            ? 0
            : self::FLAT_SHIPPING_CENTS;

        $taxCents = (int) round($subtotalCents * self::TAX_RATE);
        $totalCents = $subtotalCents + $shippingCents + $taxCents;
        $remainingForFreeShipping = max(0, self::FREE_SHIPPING_THRESHOLD_CENTS - $subtotalCents);

        return [
            'subtotal_cents' => $subtotalCents,
            'shipping_cents' => $shippingCents,
            'tax_cents' => $taxCents,
            'total_cents' => $totalCents,
            'subtotal' => round($subtotalCents / 100, 2),
            'shipping' => round($shippingCents / 100, 2),
            'tax' => round($taxCents / 100, 2),
            'total' => round($totalCents / 100, 2),
            'free_shipping_threshold' => self::FREE_SHIPPING_THRESHOLD_CENTS / 100,
            'amount_to_free_shipping' => round($remainingForFreeShipping / 100, 2),
        ];
    }
}
