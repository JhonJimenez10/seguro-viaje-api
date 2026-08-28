<?php

namespace App\Models;

use App\Enums\QuoteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'insured_id',
        'destination_country_name',
        'destination_country_code',
        'destination_region',
        'departure_date',
        'return_date',
        'days',
        'base_rate_per_day',
        'surcharge_percentage',
        'total_amount',
        'status',
        'hired_at',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'hired_at' => 'datetime',
            'status' => QuoteStatus::class,
            'base_rate_per_day' => 'decimal:2',
            'surcharge_percentage' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function insured(): BelongsTo
    {
        return $this->belongsTo(Insured::class);
    }
}