<?php

namespace App\Services\Pricing;

class PricingCalculator
{
    public function __construct(
        private readonly float $baseRatePerDay,
        private readonly array $regionSurcharges,
        private readonly float $defaultSurcharge,
    ) {}

    public static function fromConfig(): self
    {
        return new self(
            baseRatePerDay: (float) config('pricing.base_rate_per_day'),
            regionSurcharges: config('pricing.region_surcharges'),
            defaultSurcharge: (float) config('pricing.default_surcharge'),
        );
    }

    public function calculate(int $days, string $region): PricingResult
    {
        $surchargePercentage = $this->surchargeForRegion($region);

        $baseAmount = round($days * $this->baseRatePerDay, 2);
        $surchargeAmount = round($baseAmount * $surchargePercentage, 2);
        $total = round($baseAmount + $surchargeAmount, 2);

        return new PricingResult(
            days: $days,
            baseRatePerDay: $this->baseRatePerDay,
            baseAmount: $baseAmount,
            surchargePercentage: $surchargePercentage,
            surchargeAmount: $surchargeAmount,
            totalAmount: $total,
        );
    }

    private function surchargeForRegion(string $region): float
    {
        return $this->regionSurcharges[$region] ?? $this->defaultSurcharge;
    }
}