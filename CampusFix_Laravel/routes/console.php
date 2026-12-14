<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('campusfix:info', function () {
    $this->comment('CampusFix • Laravel + MySQL • SDG 9');
});

// Safe provisioning on a real host without exposing demo credentials.
Artisan::command('campusfix:create-user {email} {role=admin} {--name=}', function () {
    $email = (string) $this->argument('email');
    $role = (string) $this->argument('role');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['admin', 'technician'], true)) {
        $this->error('Valid email and role=admin|technician are required.');
        return 1;
    }
    $name = (string) ($this->option('name') ?: ucfirst($role));
    $password = (string) $this->secret('Password baru (minimal 8 karakter)');
    if (strlen($password) < 8) { $this->error('Password terlalu pendek.'); return 1; }
    User::updateOrCreate(['email'=>$email], [
        'name'=>$name, 'role'=>$role, 'password'=>Hash::make($password),
    ]);
    $this->info('Akun '.$role.' tersimpan untuk '.$email.'.');
    return 0;
});
