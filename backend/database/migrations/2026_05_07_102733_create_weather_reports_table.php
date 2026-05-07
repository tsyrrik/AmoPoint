<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('weather_reports', function (Blueprint $table) {
            $table->id();
            $table->decimal('latitude', 8, 4);
            $table->decimal('longitude', 8, 4);
            $table->string('city');
            $table->decimal('temperature', 6, 2);
            $table->decimal('wind_speed', 6, 2);
            $table->integer('weather_code');
            $table->timestamp('fetched_at')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_reports');
    }
};
