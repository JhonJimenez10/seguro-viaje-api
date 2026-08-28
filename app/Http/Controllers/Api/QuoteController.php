<?php

namespace App\Http\Controllers\Api;

use App\Actions\Quotes\CreateQuoteAction;
use App\Actions\Quotes\HireQuoteAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\HireQuoteRequest;
use App\Http\Requests\StoreQuoteRequest;
use App\Http\Resources\QuoteResource;
use App\Actions\Quotes\GenerateQuotePdfAction;
use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $quotes = Quote::with('insured')
            ->latest()
            ->paginate(15);

        return QuoteResource::collection($quotes);
    }

    public function store(StoreQuoteRequest $request, CreateQuoteAction $action)
    {
        $quote = $action->handle($request->validated());

        return QuoteResource::make($quote->load('insured'))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Quote $quote)
    {
        return QuoteResource::make($quote->load('insured'));
    }

    public function hire(HireQuoteRequest $request, Quote $quote, HireQuoteAction $action)
    {
        $quote = $action->handle($quote);

        return QuoteResource::make($quote->load('insured'));
    }
    public function pdf(Quote $quote, GenerateQuotePdfAction $action)
    {
        return $action->handle($quote)->download("cotizacion-{$quote->id}.pdf");
    }
}