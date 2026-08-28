<?php

namespace App\Enums;

enum QuoteStatus: string
{
    case Quoted = 'quoted';
    case Hired = 'hired';

    public function label(): string
    {
        return match ($this) {
            self::Quoted => 'Cotizado',
            self::Hired => 'Contratado',
        };
    }
}