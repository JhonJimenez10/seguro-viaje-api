<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insureds', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('identification_number');
            $table->string('email');
            $table->date('birth_date');
            $table->timestamps();

            $table->index('identification_number');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insureds');
    }
};