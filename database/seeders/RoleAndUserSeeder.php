<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Delapan Role Enterprise
        $roles = [
            ['id' => 1, 'name' => 'Admin Keuangan'],
            ['id' => 2, 'name' => 'Admin Kepegawaian'],
            ['id' => 3, 'name' => 'Wakil Rektor'],
            ['id' => 4, 'name' => 'Rektor'],
            ['id' => 5, 'name' => 'Staff Umum'],
            ['id' => 6, 'name' => 'Dosen Tetap'],
            ['id' => 7, 'name' => 'Dosen Luar'],
            ['id' => 8, 'name' => 'Staff IT'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['id' => $role['id']], $role);
        }

        // 2. Akun Dummy (Password Semuanya: Usindo2026)
        $password = Hash::make('Usindo2026');

        $users = [
            [
                'name' => 'Bu Wiwin (Admin Keuangan)',
                'phone' => '081111111111', 'email' => 'keuangan@sobatsindo.com',
                'password' => $password, 'role_id' => 1,
                'kategori_pegawai' => 'struktural', 'jabatan_struktural' => 'Kepala Keuangan'
            ],
            [
                'name' => 'Pak Ayung (Admin Kepegawaian)',
                'phone' => '082222222222', 'email' => 'hrd@sobatsindo.com',
                'password' => $password, 'role_id' => 2,
                'kategori_pegawai' => 'struktural', 'jabatan_struktural' => 'Kepala SDM'
            ],
            [
                'name' => 'Bapak Wakil Rektor',
                'phone' => '083333333333', 'email' => 'warek@sobatsindo.com',
                'password' => $password, 'role_id' => 3,
                'kategori_pegawai' => 'struktural', 'jabatan_struktural' => 'Wakil Rektor 2'
            ],
            [
                'name' => 'Bapak Rektor',
                'phone' => '084444444444', 'email' => 'rektor@sobatsindo.com',
                'password' => $password, 'role_id' => 4,
                'kategori_pegawai' => 'struktural', 'jabatan_struktural' => 'Rektor'
            ],
            [
                'name' => 'Mas Supri (Staff Umum / CS)',
                'phone' => '085555555555', 'email' => 'cs@sobatsindo.com',
                'password' => $password, 'role_id' => 5,
                'kategori_pegawai' => 'cs_satpam', 'golongan' => '2A'
            ],
            [
                'name' => 'Dr. Budi (Dosen Tetap)',
                'phone' => '086666666666', 'email' => 'dosen.tetap@sobatsindo.com',
                'password' => $password, 'role_id' => 6,
                'kategori_pegawai' => 'dosen_dalam', 'golongan' => '3B', 'tunjangan_fungsional' => true
            ],
            [
                'name' => 'Bapak Praktisi (Dosen Luar)',
                'phone' => '087777777777', 'email' => 'dosen.luar@sobatsindo.com',
                'password' => $password, 'role_id' => 7,
                'kategori_pegawai' => 'dosen_luar',
            ],
            [
                'name' => 'Muhamad Ramadhani',
                'phone' => '089999999999', 'email' => 'it@sobatsindo.com',
                'password' => $password, 'role_id' => 8,
                'kategori_pegawai' => 'struktural', 'jabatan_struktural' => 'Lead Developer'
            ]
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['phone' => $user['phone']], $user);
        }
    }
}