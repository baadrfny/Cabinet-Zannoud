<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabinet_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('booking_enabled')->default(true);
            $table->json('hours')->nullable();
            $table->json('closed_dates')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabinet_settings');
    }
};
