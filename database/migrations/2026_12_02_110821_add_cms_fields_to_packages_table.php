<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('name_bn')->nullable();

            $table->text('description')->nullable();
            $table->text('description_bn')->nullable();

            $table->string('badge', 100)->nullable();
            $table->string('badge_bn', 100)->nullable();

            $table->unsignedInteger('bonus_minutes')->default(0);
            $table->boolean('is_highlighted')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'name_bn',
                'description',
                'description_bn',
                'badge',
                'badge_bn',
                'bonus_minutes',
                'is_highlighted',
            ]);
        });
    }
};