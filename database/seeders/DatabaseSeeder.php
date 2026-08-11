<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'demo@textbitz.com'],
            [
                'name' => 'Demo User',
                'phone_number' => '+639171234567',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
