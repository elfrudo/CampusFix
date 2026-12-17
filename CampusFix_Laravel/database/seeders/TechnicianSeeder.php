<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class TechnicianSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('TECHNICIAN_EMAIL', 'teknisi@campusfix.test');
        $password = env('TECHNICIAN_PASSWORD');

        if (!$password) {
            throw new RuntimeException('TECHNICIAN_PASSWORD belum diatur.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Teknisi Lab',
                'password' => Hash::make($password),
                'role' => 'technician',
            ]
        );

        $this->command?->info('Akun teknisi berhasil dibuat atau diperbarui.');
    }
}
