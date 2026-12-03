<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calling_rates', function (Blueprint $table) {
            $table->string('pulse', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('calling_rates', function (Blueprint $table) {
            $table->dropColumn('pulse');
        });
    }
};