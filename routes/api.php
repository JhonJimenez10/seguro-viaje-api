<?php

use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\QuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/countries', [CountryController::class, 'index']);

Route::get('/quotes', [QuoteController::class, 'index']);
Route::post('/quotes', [QuoteController::class, 'store']);
Route::get('/quotes/{quote}', [QuoteController::class, 'show']);
Route::post('/quotes/{quote}/hire', [QuoteController::class, 'hire']);
Route::delete('/quotes/{quote}', [QuoteController::class, 'destroy']);
Route::get('/quotes/{quote}/pdf', [QuoteController::class, 'pdf']);