<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasLegacyColumns = Schema::hasColumn('appointments', 'preferred_date')
            || Schema::hasColumn('appointments', 'preferred_period');

        if ($hasLegacyColumns) {
            Schema::table('appointments', function (Blueprint $table): void {
                if (! Schema::hasColumn('appointments', 'tracking_code')) {
                    $table->string('tracking_code')->nullable()->after('id');
                }

                if (! Schema::hasColumn('appointments', 'appointment_date')) {
                    $table->date('appointment_date')->nullable()->after('email');
                }

                if (! Schema::hasColumn('appointments', 'appointment_time')) {
                    $table->time('appointment_time')->nullable()->after('appointment_date');
                }
            });

            $usedCodes = DB::table('appointments')
                ->whereNotNull('tracking_code')
                ->pluck('tracking_code')
                ->all();

            $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

            DB::table('appointments')
                ->select(['id', 'preferred_date'])
                ->orderBy('id')
                ->each(function (object $row) use (&$usedCodes, $alphabet): void {
                    do {
                        $code = 'ZN-';

                        for ($i = 0; $i < 4; $i++) {
                            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
                        }
                    } while (in_array($code, $usedCodes, true));

                    $usedCodes[] = $code;

                    DB::table('appointments')->where('id', $row->id)->update([
                        'tracking_code' => $code,
                        'appointment_date' => $row->preferred_date ?? null,
                        'appointment_time' => '09:00',
                    ]);
                });

            Schema::table('appointments', function (Blueprint $table): void {
                if (Schema::hasColumn('appointments', 'preferred_date')) {
                    $table->dropColumn('preferred_date');
                }

                if (Schema::hasColumn('appointments', 'preferred_period')) {
                    $table->dropColumn('preferred_period');
                }
            });

            Schema::table('appointments', function (Blueprint $table): void {
                $table->string('tracking_code')->nullable(false)->change();
                $table->date('appointment_date')->nullable(false)->change();
                $table->time('appointment_time')->nullable(false)->change();
            });
        }

        $indexes = collect(Schema::getIndexes('appointments'))->pluck('name')->all();

        Schema::table('appointments', function (Blueprint $table) use ($indexes): void {
            if (! in_array('appointments_tracking_code_unique', $indexes, true)) {
                $table->unique('tracking_code');
            }

            if (! in_array('appointments_status_appointment_date_index', $indexes, true)) {
                $table->index(['status', 'appointment_date']);
            }

            if (! in_array('appointments_appointment_date_appointment_time_index', $indexes, true)) {
                $table->index(['appointment_date', 'appointment_time']);
            }
        });
    }

    public function down(): void
    {
        $indexes = collect(Schema::getIndexes('appointments'))->pluck('name')->all();

        Schema::table('appointments', function (Blueprint $table) use ($indexes): void {
            if (in_array('appointments_tracking_code_unique', $indexes, true)) {
                $table->dropUnique('appointments_tracking_code_unique');
            }

            if (in_array('appointments_status_appointment_date_index', $indexes, true)) {
                $table->dropIndex('appointments_status_appointment_date_index');
            }

            if (in_array('appointments_appointment_date_appointment_time_index', $indexes, true)) {
                $table->dropIndex('appointments_appointment_date_appointment_time_index');
            }
        });

        Schema::table('appointments', function (Blueprint $table): void {
            if (! Schema::hasColumn('appointments', 'preferred_date')) {
                $table->date('preferred_date')->nullable();
            }

            if (! Schema::hasColumn('appointments', 'preferred_period')) {
                $table->string('preferred_period')->nullable();
            }
        });

        DB::table('appointments')->update([
            'preferred_date' => DB::raw('appointment_date'),
            'preferred_period' => 'morning',
        ]);

        Schema::table('appointments', function (Blueprint $table): void {
            if (Schema::hasColumn('appointments', 'tracking_code')) {
                $table->dropColumn('tracking_code');
            }

            if (Schema::hasColumn('appointments', 'appointment_date')) {
                $table->dropColumn('appointment_date');
            }

            if (Schema::hasColumn('appointments', 'appointment_time')) {
                $table->dropColumn('appointment_time');
            }
        });
    }
};
