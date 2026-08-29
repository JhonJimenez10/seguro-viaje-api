<?php

namespace App\Exceptions;

use App\Models\Quote;
use Exception;

class ActiveQuoteExistsException extends Exception
{
    public function __construct(public readonly Quote $quote)
    {
        parent::__construct('Ya existe una cotización activa para esta identificación.');
    }
}