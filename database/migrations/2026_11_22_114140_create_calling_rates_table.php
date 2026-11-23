<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calling_rates', function (Blueprint $table) {
            $table->id();

            $table->string('country', 100);
            $table->string('prefix', 10);
            $table->decimal('rate_per_minute', 10, 4);

            $table->timestamps();

            $table->unique(['country', 'prefix']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calling_rates');
    }
};