<?php

namespace App\Actions\Quotes;

use App\Models\Quote;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListQuotesAction
{
    public function handle(array $filters): LengthAwarePaginator
    {
        return Quote::with('insured')
            ->status($filters['status'] ?? null)
            ->searchTerm($filters['search'] ?? null)
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }
}