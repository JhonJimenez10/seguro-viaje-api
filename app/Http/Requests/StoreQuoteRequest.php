<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Datos del asegurado
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'identification_number' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150'],
            'birth_date' => ['required', 'date', 'before:today'],

            // Datos del viaje
            'destination_country_code' => ['required', 'string', 'size:2'],
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:departure_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'birth_date.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'departure_date.after_or_equal' => 'La fecha de salida no puede ser en el pasado.',
            'return_date.after' => 'La fecha de regreso debe ser posterior a la fecha de salida.',
            'destination_country_code.size' => 'El código de país debe tener 2 letras (ISO 3166-1 alpha-2).',
        ];
    }
}