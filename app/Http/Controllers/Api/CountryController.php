<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Countries\CountriesApiService;

class CountryController extends Controller
{
    public function index(CountriesApiService $countriesApi)
    {
        return response()->json([
            'data' => $countriesApi->all(),
        ]);
    }
}