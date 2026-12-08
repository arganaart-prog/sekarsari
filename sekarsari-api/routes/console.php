<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:reset-password {password=admin1234} {email?}', function ($password, $email = null) {
    $query = User::query();
    if ($email) {
        $query->where('email', $email);
    } else {
        $query->where('is_admin', true);
    }
    $user = $query->first() ?? User::first();
    if (!$user) {
        $this->error('User tidak ditemukan dalam database.');
        return 1;
    }
    $user->password = $password;
    $user->is_admin = true;
    $user->save();
    $this->info("Berhasil! Akun: {$user->email} | Password baru: {$password}");
})->purpose('Reset password admin user');
