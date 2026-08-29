<?php

use App\Services\Pricing\PricingCalculator;

function calculator(array $overrides = []): PricingCalculator
{
    return new PricingCalculator(
        baseRatePerDay: $overrides['base_rate_per_day'] ?? 3.0,
        regionSurcharges: $overrides['region_surcharges'] ?? [
            'South America' => 0.0,
            'Europe' => 0.20,
        ],
        defaultSurcharge: $overrides['default_surcharge'] ?? 0.20,
    );
}

test('calcula correctamente el ejemplo del enunciado: 10 días a Europa', function () {
    $result = calculator()->calculate(days: 10, region: 'Europe');

    expect($result->baseAmount)->toBe(30.0)
        ->and($result->surchargePercentage)->toBe(0.20)
        ->and($result->surchargeAmount)->toBe(6.0)
        ->and($result->totalAmount)->toBe(36.0);
});

test('no aplica recargo para South America (0%)', function () {
    $result = calculator()->calculate(days: 5, region: 'South America');

    expect($result->baseAmount)->toBe(15.0)
        ->and($result->surchargeAmount)->toBe(0.0)
        ->and($result->totalAmount)->toBe(15.0);
});

test('usa el recargo por defecto si la región no está mapeada', function () {
    $result = calculator(['default_surcharge' => 0.35])
        ->calculate(days: 4, region: 'Antarctica');

    expect($result->surchargePercentage)->toBe(0.35);
});

test('un viaje de 1 día cobra exactamente la tarifa base', function () {
    $result = calculator()->calculate(days: 1, region: 'South America');

    expect($result->totalAmount)->toBe(3.0);
});