<?php

namespace App\Services\Pricing;

final class PricingResult
{
    public function __construct(
        public readonly int $days,
        public readonly float $baseRatePerDay,
        public readonly float $baseAmount,
        public readonly float $surchargePercentage,
        public readonly float $surchargeAmount,
        public readonly float $totalAmount,
    ) {}
}