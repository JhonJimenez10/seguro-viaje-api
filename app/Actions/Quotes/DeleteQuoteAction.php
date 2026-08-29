<?php

namespace App\Actions\Quotes;

use App\Enums\QuoteStatus;
use App\Models\Quote;
use DomainException;

class DeleteQuoteAction
{
    public function handle(Quote $quote): void
    {
        if ($quote->status === QuoteStatus::Hired) {
            throw new DomainException('No se puede eliminar una cotización que ya fue contratada.');
        }

        $quote->delete();
    }
}