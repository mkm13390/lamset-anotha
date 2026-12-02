<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL و ADMIN_PASSWORD غير موجودين في .env؛ لم يتم إنشاء حساب مدير.');
            return;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = env('ADMIN_NAME', 'مدير لمسة أنوثة');
        $user->phone = env('ADMIN_PHONE') ?: null;
        $user->password = Hash::make($password);
        $user->role = 'admin';
        $user->is_active = true;
        $user->save();

        $this->command?->info('تم إنشاء/تحديث حساب المدير: '.$email);
    }
}
