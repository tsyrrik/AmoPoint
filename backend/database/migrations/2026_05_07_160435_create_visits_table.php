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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->ipAddress('ip');
            $table->string('city')->nullable();
            $table->string('country', 2)->nullable();
            $table->string('device');
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            $table->text('page_url');
            $table->text('referrer')->nullable();
            $table->string('language', 16)->nullable();
            $table->string('screen', 16)->nullable();
            $table->text('user_agent');
            $table->string('visitor_hash', 64);
            $table->timestamp('created_at')->index();

            $table->index(['visitor_hash', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
