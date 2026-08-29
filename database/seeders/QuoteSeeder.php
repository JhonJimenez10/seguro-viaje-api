<?php

namespace Database\Seeders;

use App\Models\Quote;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    public function run(): void
    {
        // 10 cotizaciones sin contratar
        Quote::factory()->count(10)->create();

        // 5 ya contratadas
        Quote::factory()->count(5)->hired()->create();
    }
}