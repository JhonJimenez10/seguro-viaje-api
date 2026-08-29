<?php

namespace Database\Factories;

use App\Enums\QuoteStatus;
use App\Models\Insured;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteFactory extends Factory
{
    protected $model = Quote::class;

    private const DESTINATIONS = [
        ['name' => 'Ecuador', 'code' => 'EC', 'region' => 'South America', 'surcharge' => 0.0],
        ['name' => 'Colombia', 'code' => 'CO', 'region' => 'South America', 'surcharge' => 0.0],
        ['name' => 'United States', 'code' => 'US', 'region' => 'North America', 'surcharge' => 0.15],
        ['name' => 'Spain', 'code' => 'ES', 'region' => 'Europe', 'surcharge' => 0.20],
        ['name' => 'France', 'code' => 'FR', 'region' => 'Europe', 'surcharge' => 0.20],
        ['name' => 'Japan', 'code' => 'JP', 'region' => 'Asia', 'surcharge' => 0.25],
        ['name' => 'South Africa', 'code' => 'ZA', 'region' => 'Africa', 'surcharge' => 0.20],
        ['name' => 'Australia', 'code' => 'AU', 'region' => 'Oceania', 'surcharge' => 0.25],
    ];

    public function definition(): array
    {
        $destination = $this->faker->randomElement(self::DESTINATIONS);
        $days = $this->faker->numberBetween(3, 21);
        $baseRatePerDay = 3.0;

        $departureDate = $this->faker->dateTimeBetween('-2 months', '+2 months');
        $returnDate = (clone $departureDate)->modify("+{$days} days");

        $baseAmount = $days * $baseRatePerDay;
        $totalAmount = round($baseAmount + ($baseAmount * $destination['surcharge']), 2);

        return [
            'insured_id' => Insured::factory(),
            'destination_country_name' => $destination['name'],
            'destination_country_code' => $destination['code'],
            'destination_region' => $destination['region'],
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'days' => $days,
            'base_rate_per_day' => $baseRatePerDay,
            'surcharge_percentage' => $destination['surcharge'],
            'total_amount' => $totalAmount,
            'status' => QuoteStatus::Quoted,
            'hired_at' => null,
        ];
    }

    public function hired(): static
    {
        return $this->state(fn () => [
            'status' => QuoteStatus::Hired,
            'hired_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}