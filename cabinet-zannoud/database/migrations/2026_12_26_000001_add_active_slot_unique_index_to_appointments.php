<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['sqlite', 'pgsql'], true)) {
            return;
        }

        $indexes = collect(Schema::getIndexes('appointments'))->pluck('name')->all();

        if (in_array('appointments_active_slot_unique', $indexes, true)) {
            return;
        }

        DB::statement(
            "CREATE UNIQUE INDEX IF NOT EXISTS appointments_active_slot_unique
             ON appointments (appointment_date, appointment_time)
             WHERE status IN ('pending', 'accepted')"
        );
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['sqlite', 'pgsql'], true)) {
            return;
        }

        $indexes = collect(Schema::getIndexes('appointments'))->pluck('name')->all();

        if (! in_array('appointments_active_slot_unique', $indexes, true)) {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS appointments_active_slot_unique');
    }
};
