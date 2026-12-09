<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kostmarket.test'],
            [
                'name' => 'Administrator KostMarket',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );
    }
}
