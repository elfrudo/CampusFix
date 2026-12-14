
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@campusfix.test');
        $password = env('ADMIN_PASSWORD');

        if (!$password) {
            throw new RuntimeException('ADMIN_PASSWORD belum diatur.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin IT',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        $this->command?->info('Akun admin berhasil dibuat atau diperbarui.');
    }
}
