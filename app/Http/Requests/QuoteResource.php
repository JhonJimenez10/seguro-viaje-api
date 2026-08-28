<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'insured' => [
                'id' => $this->insured->id,
                'full_name' => $this->insured->fullName(),
                'identification_number' => $this->insured->identification_number,
                'email' => $this->insured->email,
            ],
            'destination' => [
                'country_name' => $this->destination_country_name,
                'country_code' => $this->destination_country_code,
                'region' => $this->destination_region,
            ],
            'departure_date' => $this->departure_date->toDateString(),
            'return_date' => $this->return_date->toDateString(),
            'days' => $this->days,
            'pricing' => [
                'base_rate_per_day' => (float) $this->base_rate_per_day,
                'surcharge_percentage' => (float) $this->surcharge_percentage,
                'total_amount' => (float) $this->total_amount,
            ],
            'hired_at' => $this->hired_at?->toDateTimeString(),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}