<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->date('preferred_date');
            $table->enum('preferred_period', ['morning', 'afternoon']);
            $table->enum('visit_type', ['consultation', 'followup', 'urgent'])->default('consultation');
            $table->enum('insurance', ['none', 'cnss', 'cnops', 'amo', 'other'])->default('none');
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'accepted', 'refused'])->default('pending');
            $table->text('doctor_note')->nullable();
            $table->string('locale', 2)->default('fr');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
