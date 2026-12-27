<?php

namespace Database\Seeders;

use App\Models\CabinetSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew([
            'email' => env('ADMIN_EMAIL', 'dr.zannoud@cabinet-zannoud.ma'),
        ]);

        if (! $admin->exists) {
            $password = env('ADMIN_PASSWORD');

            if (blank($password)) {
                throw new RuntimeException(
                    'ADMIN_PASSWORD must be set in the environment before seeding the initial admin user.'
                );
            }

            $admin->name = 'Dr Mohamed Zannoud';
            $admin->password = Hash::make((string) $password);
            $admin->save();
        }

        CabinetSetting::current();

        $this->call(ServiceSeeder::class);
    }
}
