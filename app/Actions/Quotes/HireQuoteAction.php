<?php

namespace App\Actions\Quotes;

use App\Enums\QuoteStatus;
use App\Models\Quote;
use DomainException;

class HireQuoteAction
{
    public function handle(Quote $quote): Quote
    {
        if ($quote->status === QuoteStatus::Hired) {
            throw new DomainException('Esta cotización ya fue contratada.');
        }

        $quote->update([
            'status' => QuoteStatus::Hired,
            'hired_at' => now(),
        ]);

        return $quote->fresh();
    }
}