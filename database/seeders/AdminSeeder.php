<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat atau memperbarui akun admin awal dari ADMIN_EMAIL / ADMIN_PASSWORD.
     */
    public function run(): void
    {
        $email = str()->lower(trim((string) config('portal.admin.email')));
        $password = config('portal.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di .env. Akun admin dilewati.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('portal.admin.name', 'Administrator'),
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
        );

        $this->command?->info("Akun admin siap: {$email}");
    }
}
