<?php

namespace Database\Seeders;

use App\Models\CabinetSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'dr.zannoud@cabinet-zannoud.ma')],
            [
                'name' => 'Dr Mohamed Zannoud',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            ],
        );

        CabinetSetting::current();

        $this->call(ServiceSeeder::class);
    }
}
