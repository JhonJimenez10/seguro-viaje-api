<?php

namespace App\Actions\Quotes;

use App\Exceptions\CountriesApiException;
use App\Services\Countries\CountriesApiService;
use App\Services\Pricing\PricingCalculator;
use App\Services\Pricing\PricingResult;
use Carbon\Carbon;
use InvalidArgumentException;

class CalculateQuoteAction
{
    public function __construct(
        private readonly CountriesApiService $countriesApi,
        private readonly PricingCalculator $pricingCalculator,
    ) {}

    /**
     * @return array{country: array, days: int, pricing: PricingResult}
     */
    public function handle(string $countryCode, Carbon $departureDate, Carbon $returnDate): array
    {
        $country = $this->findCountry($countryCode);

        $days = (int) $departureDate->diffInDays($returnDate);

        if ($days < 1) {
            throw new InvalidArgumentException('El viaje debe durar al menos 1 día.');
        }

        $pricing = $this->pricingCalculator->calculate($days, $country['region']);

        return [
            'country' => $country,
            'days' => $days,
            'pricing' => $pricing,
        ];
    }

    private function findCountry(string $code): array
    {
        $countries = $this->countriesApi->all();

        $country = collect($countries)->firstWhere('code', strtoupper($code));

        if (! $country) {
            throw CountriesApiException::unexpectedResponse();
        }

        return $country;
    }
}