<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('insured_id')
                ->constrained('insureds')
                ->cascadeOnDelete();

            // Datos del destino (guardamos snapshot, no solo referencia,
            // porque una cotización debe conservar el nombre/región del
            // país tal como estaban al momento de cotizar).
            $table->string('destination_country_name');
            $table->string('destination_country_code', 3);
            $table->string('destination_region');

            $table->date('departure_date');
            $table->date('return_date');
            $table->unsignedInteger('days');

            // Snapshot del cálculo (piden guardarlo explícitamente).
            $table->decimal('base_rate_per_day', 8, 2);
            $table->decimal('surcharge_percentage', 5, 2);
            $table->decimal('total_amount', 10, 2);

            $table->string('status')->default('quoted');
            $table->timestamp('hired_at')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};