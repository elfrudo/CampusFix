
<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(
            ['name' => 'Jaringan / Wi-Fi'],
            [
                'description' => 'Gangguan internet dan konektivitas.',
                'is_active' => true,
            ]
        );

        Category::firstOrCreate(
            ['name' => 'Komputer Laboratorium'],
            [
                'description' => 'Masalah PC, periferal, dan software lab.',
                'is_active' => true,
            ]
        );

        Category::firstOrCreate(
            ['name' => 'Akun & Aplikasi'],
            [
                'description' => 'Masalah login dan aplikasi perkuliahan.',
                'is_active' => true,
            ]
        );

        Category::firstOrCreate(
            ['name' => 'Proyektor & Audio'],
            [
                'description' => 'Perangkat presentasi ruang kelas.',
                'is_active' => true,
            ]
        );

        $this->command?->info('Kategori berhasil dibuat.');
    }
}
