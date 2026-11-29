<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make(env('SEED_PASSWORD', 'admin')),
                'role' => 'admin'
            ],
            [
                'nama' => 'Dokter',
                'email' => 'dokter@gmail.com',
                'password' => Hash::make(env('SEED_PASSWORD', 'dokter')),
                'role' => 'dokter'
            ],
            [
                'nama' => 'Pasien',
                'email' => 'pasien@gmail.com',
                'password' => Hash::make(env('SEED_PASSWORD', 'pasien')),
                'role' => 'pasien'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}