<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['super_admin', 'ormawa', 'sponsor'] as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }

        // Akun bawaan aktif dan terverifikasi agar semua role bisa langsung dicoba.
        $accounts = [
            ['name' => 'Super Admin Demo', 'email' => 'admin@collabspace.test', 'role' => 'super_admin'],
            ['name' => 'BEM KM IPB University', 'email' => 'ormawa@collabspace.test', 'role' => 'ormawa'],
            ['name' => 'Himpunan Mahasiswa Komputer', 'email' => 'ormawa.pending@collabspace.test', 'role' => 'ormawa'],
            ['name' => 'UKM Musik & Seni', 'email' => 'ormawa.revisi@collabspace.test', 'role' => 'ormawa'],
            ['name' => 'PT Kopi Nusantara Tbk', 'email' => 'sponsor@collabspace.test', 'role' => 'sponsor'],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => 'password', // Kata sandi yang sama untuk semua akun demo.
                    'account_status' => 'active',
                    'email_verified_at' => now(),
                ],
            );

            $user->syncRoles([$account['role']]);
        }
    }
}
