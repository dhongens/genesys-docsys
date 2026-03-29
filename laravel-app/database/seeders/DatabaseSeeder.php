<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $seedUsers = [
            [
                'name' => 'Dhon Admin',
                'username' => 'dhondev',
                'email' => 'dhondev@docsys.local',
                'role' => 'super_user',
                'password' => 'dhon2DCC',
            ],
            [
                'name' => 'Default Administrator',
                'username' => 'admin01',
                'email' => 'admin01@docsys.local',
                'role' => 'administrator',
                'password' => 'admin1234',
            ],
            [
                'name' => 'Default Manager',
                'username' => 'manager01',
                'email' => 'manager01@docsys.local',
                'role' => 'manager',
                'password' => 'manager1234',
            ],
            [
                'name' => 'Default User',
                'username' => 'user01',
                'email' => 'user01@docsys.local',
                'role' => 'user',
                'password' => 'user1234',
            ],
        ];

        foreach ($seedUsers as $seedUser) {
            $payload = [
                'name' => $seedUser['name'],
                'email' => $seedUser['email'],
                'role' => $seedUser['role'],
                'password' => Hash::make($seedUser['password']),
                'email_verified_at' => now(),
            ];

            if (Schema::hasColumn('users', 'is_active')) {
                $payload['is_active'] = true;
            }

            User::updateOrCreate(
                ['username' => $seedUser['username']],
                $payload
            );
        }
    }
}
