<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $username = env('SEED_USER_USERNAME');
        $password = env('SEED_USER_PASSWORD');

        if (blank($username) || blank($password)) {
            $this->command?->warn('Skipped seeding test user: SEED_USER_USERNAME or SEED_USER_PASSWORD is not set in .env.');

            return;
        }

        User::updateOrCreate(
            ['username' => $username],
            [
                'name' => env('SEED_USER_NAME', 'Test User'),
                'password' => $password,
            ],
        );
    }
}
