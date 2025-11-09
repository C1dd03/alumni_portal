<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call AdminSeeder to create default admin account
        $this->call(\Database\Seeders\AdminSeeder::class);

        // Optional: Create a test user if needed
        // \App\Models\User::factory()->create([
        //     'first_name' => 'Test',
        //     'middle_name' => null,
        //     'last_name' => 'User',
        //     'email' => 'test@example.com',
        //     'password' => bcrypt('password123'),
        //     'role' => 'alumni',
        //     'is_approved' => true,
        // ]);
    }
}
