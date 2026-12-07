<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Alya Pratama (Admin)',
                'email' => 'admin@cargotrace.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Bima Wijaya (Operator)',
                'email' => 'operator@cargotrace.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_OPERATOR,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'PT Nusantara Export',
                'email' => 'customer@cargotrace.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'EuroTrade Imports BV',
                'email' => 'customer2@cargotrace.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
