<?php

namespace App\Services;

use App\Models\InternationalShippingRate;
use App\Models\ShippingRate;
use App\Models\ShippingZoneLocation;

class ShippingQuoteService
{
    public function quote(
        string $delivery,
        ?string $governorate,
        ?string $wilayat,
        float $subtotal,
        string $payment,
        float $weightKg = 0.0
    ): array {
        if ($delivery === 'pickup') {
            return [
                'configured' => true,
                'shipping_zone_id' => null,
                'shipping_service_id' => null,
                'fee' => 0.0,
                'label' => 'استلام من المتجر',
                'estimated_days' => null,
            ];
        }

        if ($delivery === 'office') {
            return [
                'configured' => true,
                'shipping_zone_id' => null,
                'shipping_service_id' => null,
                'fee' => 1.000,
                'label' => 'استلام من مكتب التوصيل',
                'estimated_days' => null,
            ];
        }

        if ($delivery === 'courier') {
            return [
                'configured' => true,
                'shipping_zone_id' => null,
                'shipping_service_id' => null,
                'fee' => 2.000,
                'label' => 'توصيل عبر مندوب إلى المنزل',
                'estimated_days' => null,
            ];
        }

        if ($delivery === 'international') {
            $rate = InternationalShippingRate::rateForWeight($weightKg);

            if (! $rate) {
                return [
                    'configured' => false,
                    'shipping_zone_id' => null,
                    'shipping_service_id' => null,
                    'fee' => 0.0,
                    'label' => 'يرجى التواصل معنا لحساب سعر الشحن الدولي لهذا الوزن',
                    'estimated_days' => null,
                ];
            }

            return [
                'configured' => true,
                'shipping_zone_id' => null,
                'shipping_service_id' => null,
                'fee' => round((float) $rate->price, 3),
                'label' => $rate->label ?: 'شحن دولي',
                'estimated_days' => null,
            ];
        }

        $governorate = trim((string) $governorate);
        $wilayat = trim((string) $wilayat);

        if ($governorate === '' || $wilayat === '') {
            return $this->unconfigured();
        }

        $locations = ShippingZoneLocation::query()
            ->with([
                'zone.rates' => fn ($query) =>
                    $query
                        ->where('is_active', true)
                        ->with('service'),
            ])
            ->where('country_code', 'OM')
            ->whereHas(
                'zone',
                fn ($query) =>
                    $query->where('is_active', true)
            )
            ->where(function ($query) use ($governorate) {
                $query
                    ->where('governorate', $governorate)
                    ->orWhereNull('governorate');
            })
            ->where(function ($query) use ($wilayat) {
                $query
                    ->where('wilayat', $wilayat)
                    ->orWhereNull('wilayat');
            })
            ->get()
            ->sortByDesc(function ($location) use (
                $governorate,
                $wilayat
            ) {
                return ($location->governorate === $governorate
                    ? 2
                    : 0)
                    + ($location->wilayat === $wilayat
                        ? 1
                        : 0);
            });

        $quotes = collect();

        foreach ($locations as $location) {
            foreach ($location->zone?->rates ?? [] as $rate) {
                $quote = $this->rateQuote(
                    $rate,
                    $subtotal,
                    $payment
                );

                if ($quote !== null) {
                    $quotes->push($quote);
                }
            }
        }

        return $quotes
            ->sortBy('fee')
            ->first()
            ?? $this->unconfigured();
    }

    public function lowestFreeShippingThreshold(): ?float
    {
        $value = ShippingRate::query()
            ->where('is_active', true)
            ->whereNotNull('free_shipping_threshold')
            ->where('free_shipping_threshold', '>', 0)
            ->min('free_shipping_threshold');

        return $value === null
            ? null
            : (float) $value;
    }

    private function rateQuote(
        ShippingRate $rate,
        float $subtotal,
        string $payment
    ): ?array {
        $service = $rate->service;

        if (! $service || ! $service->is_active) {
            return null;
        }

        if (
            $subtotal < (float) $rate->min_order_amount
            || (
                $rate->max_order_amount !== null
                && $subtotal > (float) $rate->max_order_amount
            )
        ) {
            return null;
        }

        if (
            $payment === 'cod'
            && (
                ! $rate->cod_available
                || ! $service->supports_cod
            )
        ) {
            return null;
        }

        $freeThreshold =
            $rate->free_shipping_threshold !== null
                ? (float) $rate->free_shipping_threshold
                : null;

        $fee = $freeThreshold !== null
            && $subtotal >= $freeThreshold
                ? 0.0
                : (float) $rate->base_price;

        if ($payment === 'cod') {
            $fee += (float) $rate->cod_fee;
        }

        $days = null;

        if (
            $service->estimated_days_min !== null
            || $service->estimated_days_max !== null
        ) {
            $days = trim(
                ($service->estimated_days_min ?? '')
                . (
                    $service->estimated_days_max !== null
                    ? '–' . $service->estimated_days_max
                    : ''
                )
            );
        }

        return [
            'configured' => true,
            'shipping_zone_id' => $rate->shipping_zone_id,
            'shipping_service_id' =>
                $rate->shipping_service_id,
            'fee' => round($fee, 3),
            'label' => $service->name_ar,
            'estimated_days' => $days,
        ];
    }

    private function unconfigured(): array
    {
        return [
            'configured' => false,
            'shipping_zone_id' => null,
            'shipping_service_id' => null,
            'fee' => 0.0,
            'label' => 'لا يتوفر سعر شحن لهذا العنوان حاليًا',
            'estimated_days' => null,
        ];
    }
}
