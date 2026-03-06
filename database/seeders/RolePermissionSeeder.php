<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache permission dan role
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar permission
        Permission::create(['name' => 'manage barang']);
        Permission::create(['name' => 'delete barang']);

        Permission::create(['name' => 'view kategori']);
        Permission::create(['name' => 'manage kategori']);

        Permission::create(['name' => 'view lokasi']);
        Permission::create(['name' => 'manage lokasi']);

        // Buat role
        $customerRole = Role::create(['name' => 'customer']);
        $petugasRole = Role::create(['name' => 'petugas']);
        $adminRole   = Role::create(['name' => 'admin']);

        // Role customer (tidak punya permission khusus, hanya bisa lihat katalog)
        // Customer bisa akses katalog dan cart via route biasa

        // Role petugas
        $petugasRole->givePermissionTo([
            'manage barang',
            'view kategori',
            'view lokasi',
        ]);

        // Role admin (dapat semua permission)
        $adminRole->givePermissionTo(Permission::all());
    }
}
