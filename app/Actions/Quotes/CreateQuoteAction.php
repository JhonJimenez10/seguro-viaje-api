<?php

namespace App\Actions\Quotes;

use App\Enums\QuoteStatus;
use App\Exceptions\ActiveQuoteExistsException;
use App\Models\Insured;
use App\Models\Quote;
use Illuminate\Support\Facades\DB;

class CreateQuoteAction
{
    public function __construct(
        private readonly CalculateQuoteAction $calculateQuote,
    ) {}

    public function handle(array $data): Quote
    {
        $this->ensureNoActiveQuoteExists($data['identification_number']);

        $result = $this->calculateQuote->handle(
            countryCode: $data['destination_country_code'],
            departureDate: \Carbon\Carbon::parse($data['departure_date']),
            returnDate: \Carbon\Carbon::parse($data['return_date']),
        );

        return DB::transaction(function () use ($data, $result) {
            $insured = Insured::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'identification_number' => $data['identification_number'],
                'email' => $data['email'],
                'birth_date' => $data['birth_date'],
            ]);

            $pricing = $result['pricing'];

            return Quote::create([
                'insured_id' => $insured->id,
                'destination_country_name' => $result['country']['name'],
                'destination_country_code' => $result['country']['code'],
                'destination_region' => $result['country']['region'],
                'departure_date' => $data['departure_date'],
                'return_date' => $data['return_date'],
                'days' => $result['days'],
                'base_rate_per_day' => $pricing->baseRatePerDay,
                'surcharge_percentage' => $pricing->surchargePercentage,
                'total_amount' => $pricing->totalAmount,
                'status' => QuoteStatus::Quoted,
            ]);
        });
    }
    private function ensureNoActiveQuoteExists(string $identificationNumber): void
    {
        $existing = Quote::with('insured')
            ->whereHas('insured', fn ($q) => $q->where('identification_number', $identificationNumber))
            ->where('status', QuoteStatus::Quoted)
            ->latest()
            ->first();

        if ($existing) {
            throw new ActiveQuoteExistsException($existing);
        }
    }
}