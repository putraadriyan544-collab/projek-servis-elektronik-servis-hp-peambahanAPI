<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'kelola-akun',
            'kelola-pengaturan',
            'kelola-kategori-hp',
            'kelola-stok',
            'kelola-servis',
            'diagnosa-servis',
            'perbaikan-servis',
            'qc-servis',
            'pembayaran-servis',
            'lihat-laporan',
            'persetujuan-pelanggan',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $teknisi = Role::firstOrCreate(['name' => 'teknisi', 'guard_name' => 'web']);
        $pelanggan = Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);

        $admin->syncPermissions([
            'kelola-akun',
            'kelola-pengaturan',
            'kelola-kategori-hp',
            'kelola-stok',
            'kelola-servis',
            'pembayaran-servis',
            'lihat-laporan',
        ]);

        $teknisi->syncPermissions([
            'diagnosa-servis',
            'perbaikan-servis',
            'qc-servis',
            'lihat-laporan',
        ]);

        $pelanggan->syncPermissions([
            'persetujuan-pelanggan',
        ]);
    }
}
