<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User admin
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@ojan.com',
            'password' => bcrypt('AdminOjan123'), 
        ]);

        $this->call([
            BerandaSeeder::class,
            KontakSeeder::class,
            ProjekSeeder::class,
        ]);
    }
}
