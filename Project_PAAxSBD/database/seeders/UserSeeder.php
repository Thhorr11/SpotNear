<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin123@gmail.com'],
            [
                'name' => 'Admin SportNear',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'thoriq123@gmail.com'],
            [
                'name' => 'Customer SportNear',
                'password' => Hash::make('12345678'),
                'role' => 'customer',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'customer123@gmail.com'],
            [
                'name' => 'Rani Customer',
                'password' => Hash::make('12345678'),
                'role' => 'customer',
            ],
        );
    }
}
