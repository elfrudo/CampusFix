<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Seeder akun demo diblokir pada production. Jalankan migrasi saja.');
            return;
        }

        $admin = User::updateOrCreate(['email' => 'admin@campusfix.test'], [
            'name' => 'Admin IT', 'password' => Hash::make(env('DEMO_ADMIN_PASSWORD') ?: 'Admin12345!'), 'role' => 'admin',
        ]);
        $tech = User::updateOrCreate(['email' => 'teknisi@campusfix.test'], [
            'name' => 'Teknisi Lab', 'password' => Hash::make(env('DEMO_TECH_PASSWORD') ?: 'Teknisi12345!'), 'role' => 'technician',
        ]);
        $reporter = User::updateOrCreate(['email' => 'pelapor@campusfix.test'], [
            'name' => 'Mahasiswa Demo', 'password' => Hash::make(env('DEMO_REPORTER_PASSWORD') ?: 'Pelapor12345!'), 'role' => 'reporter',
        ]);

        $network = Category::firstOrCreate(['name' => 'Jaringan / Wi-Fi'], ['description' => 'Gangguan internet dan konektivitas.', 'is_active' => true]);
        $computer = Category::firstOrCreate(['name' => 'Komputer Laboratorium'], ['description' => 'Masalah PC, periferal, dan software lab.', 'is_active' => true]);
        Category::firstOrCreate(['name' => 'Akun & Aplikasi'], ['description' => 'Masalah login dan aplikasi perkuliahan.', 'is_active' => true]);
        Category::firstOrCreate(['name' => 'Proyektor & Audio'], ['description' => 'Perangkat presentasi ruang kelas.', 'is_active' => true]);

        DB::transaction(function () use ($reporter, $tech, $admin, $network, $computer) {
            if (Ticket::where('title', 'Wi-Fi lantai 3 tidak terhubung')->where('reporter_id', $reporter->id)->exists()) return;
            $t1 = Ticket::create([
                'reporter_id' => $reporter->id, 'category_id' => $network->id, 'assigned_to' => $tech->id,
                'title' => 'Wi-Fi lantai 3 tidak terhubung', 'location' => 'Gedung A, lantai 3',
                'description' => 'Perangkat mahasiswa tidak bisa terhubung ke jaringan kampus sejak pagi.',
                'priority' => 'high', 'status' => 'in_progress',
            ]);
            $t1->updates()->create(['user_id'=>$reporter->id,'event'=>'created','old_status'=>null,'new_status'=>'open','note'=>'Tiket dibuat oleh pelapor.']);
            $t1->updates()->create(['user_id'=>$admin->id,'event'=>'assigned','old_status'=>'open','new_status'=>'open','note'=>'Ditugaskan kepada Teknisi Lab.']);
            $t1->updates()->create(['user_id'=>$tech->id,'event'=>'status','old_status'=>'open','new_status'=>'in_progress','note'=>'Pemeriksaan access point sedang dilakukan.']);
            $t2 = Ticket::create([
                'reporter_id' => $reporter->id, 'category_id' => $computer->id,
                'title' => 'Keyboard PC lab tidak responsif', 'location' => 'Lab Komputer B-205',
                'description' => 'Tombol enter dan spasi tidak berfungsi pada PC nomor 12.',
                'priority' => 'medium', 'status' => 'open',
            ]);
            $t2->updates()->create(['user_id'=>$reporter->id,'event'=>'created','old_status'=>null,'new_status'=>'open','note'=>'Tiket dibuat oleh pelapor.']);
        });
    }
}
