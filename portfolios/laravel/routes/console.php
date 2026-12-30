<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('admin:create', function () {
    $email = $this->ask('البريد');
    $password = $this->secret('كلمة المرور (12 حرفا على الأقل)');
    if (strlen($password) < 12) {
        return $this->error('كلمة المرور قصيرة');
    }
    User::updateOrCreate(['email' => $email], ['name' => 'admin', 'password' => Hash::make($password)]);
    $this->info('تم إنشاء الحساب');
});
