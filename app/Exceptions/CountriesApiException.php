<?php

namespace App\Exceptions;

use Exception;

class CountriesApiException extends Exception
{
    public static function unavailable(): self
    {
        return new self('El servicio de países no está disponible en este momento. Intenta nuevamente en unos minutos.');
    }

    public static function timeout(): self
    {
        return new self('El servicio de países tardó demasiado en responder. Intenta nuevamente.');
    }

    public static function unexpectedResponse(): self
    {
        return new self('El servicio de países devolvió una respuesta inesperada.');
    }
}