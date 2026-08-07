<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ExtraUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Budi',   'email' => 'budi@gmail.com'],
            ['name' => 'Cahya',  'email' => 'cahya@gmail.com'],
            ['name' => 'Dewi',   'email' => 'dewi@gmail.com'],
            ['name' => 'Eka',    'email' => 'eka@gmail.com'],
            ['name' => 'Fitri',  'email' => 'fitri@gmail.com'],
            ['name' => 'Gilang', 'email' => 'gilang@gmail.com'],
            ['name' => 'Hana',   'email' => 'hana@gmail.com'],
            ['name' => 'Irfan',  'email' => 'irfan@gmail.com'],
        ];

        foreach ($users as $data) {
            if (User::where('email', $data['email'])->exists()) {
                $this->command->warn("Lewati: {$data['email']} sudah ada.");
                continue;
            }

            User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'role'     => 'karyawan',
                'password' => bcrypt('sandi1234'),
            ]);

            $this->command->info("Dibuat: {$data['name']} ({$data['email']})");
        }

        $this->command->info('=== Selesai: 8 user karyawan baru ===');
    }
}
