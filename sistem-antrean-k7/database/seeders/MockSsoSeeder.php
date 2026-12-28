<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class MockSsoSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Klinik Demo',
                'email' => 'admin@unisa.local',
                'password' => 'AdminDemo123!',
                'sso_subject' => 'MOCK-ADMIN-UNISA',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Registrasi Demo',
                'email' => 'registrasi@unisa.local',
                'password' => 'DaftarDemo123!',
                'sso_subject' => 'MOCK-REGISTRASI-UNISA',
                'role' => 'registration',
            ],
            [
                'name' => 'Dokter Demo',
                'email' => 'dokter@unisa.local',
                'password' => 'DokterDemo123!',
                'sso_subject' => 'DOKTER-DEMO-01',
                'role' => 'doctor',
            ],
            [
                'name' => 'Petugas Farmasi Demo',
                'email' => 'farmasi@unisa.local',
                'password' => 'FarmasiDemo123!',
                'sso_subject' => 'MOCK-FARMASI-UNISA',
                'role' => 'pharmacy',
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    ...$user,
                    'is_active' => true,
                ],
            );
        }
    }
}
