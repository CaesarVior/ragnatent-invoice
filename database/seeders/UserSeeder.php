<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil role_id untuk Admin dari tabel roles
        $adminRoleId = DB::table('user_roles')->where('name', 'Admin')->value('id');

        if (!$adminRoleId) {
            throw new \Exception("Role 'Admin' not found. Make sure to run RoleSeeder first.");
        }

        // Masukkan user baru ke tabel users
        DB::table('users')->insert([
            'id' => Str::uuid()->toString(),
            'email' => 'admin@gmail.com',
            'name' => 'Admin',
            'password' => Hash::make('@Admin_ganteng1'),
            'photo' => null,
            'user_roles_id' => $adminRoleId, // Pastikan kolom ini benar di database
            'nis' => '12345/6789/0123',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
