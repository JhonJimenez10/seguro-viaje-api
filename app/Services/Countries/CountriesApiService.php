<?php

namespace App\Services\Countries;

interface CountriesApiService
{
    /**
     * @return array<int, array{name: string, code: string, region: string, flag: string}>
     */
    public function all(): array;
}