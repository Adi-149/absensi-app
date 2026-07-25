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
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('sandi1234'),
        ]);

        User::factory()->create([
            'name' => 'Adil',
            'email' => 'adil@gmail.com',
            'role' => 'karyawan',
            'password' => bcrypt('sandi1234'),
        ]);

        User::factory()->create([
            'name' => 'Faris',
            'email' => 'faris@gmail.com',
            'role' => 'karyawan',
            'password' => bcrypt('sandi1234'),
        ]);

        $this->call(ShiftSeeder::class);
    }
}
