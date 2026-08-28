<?php

namespace App\Actions\Quotes;

use App\Models\Quote;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdf;

class GenerateQuotePdfAction
{
    public function handle(Quote $quote): DomPdf
    {
        $quote->loadMissing('insured');

        return Pdf::loadView('pdfs.quote', [
            'quote' => $quote,
        ])->setPaper('a4');
    }
}