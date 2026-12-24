<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole     = Role::where('nama_role', 'Admin')->first();
        $aslabRole     = Role::where('nama_role', 'Asisten Lab')->first();
        $mahasiswaRole = Role::where('nama_role', 'Mahasiswa')->first();
        $ketingRole    = Role::where('nama_role', 'Ketua Tingkat')->first();

        $mahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@gmail.com'],
            [
                'nim_nip'       => '531424001',
                'name'          => 'Mahasiswa',
                'password'      => Hash::make('password'),
                'no_wa'         => '081234567891',
                'kelas_jurusan' => 'SI-A',
                'angkatan'      => '2024',
                'keting'        => false,
            ]
        );
        $mahasiswa->roles()->sync([$mahasiswaRole->id]);

        $keting = User::updateOrCreate(
            ['email' => 'keting@gmail.com'],
            [
                'nim_nip'       => '531424002',
                'name'          => 'Ketua Tingkat',
                'password'      => Hash::make('password'),
                'no_wa'         => '081234567892',
                'kelas_jurusan' => 'SI-A',
                'angkatan'      => '2024',
                'keting'        => true,
            ]
        );
        $keting->roles()->sync([$mahasiswaRole->id, $ketingRole->id]);

        $aslab = User::updateOrCreate(
            ['email' => 'aslab@gmail.com'],
            [
                'nim_nip'       => '531424003',
                'name'          => 'Asisten Lab',
                'password'      => Hash::make('password'),
                'no_wa'         => '081234567893',
                'kelas_jurusan' => 'SI-A',
                'angkatan'      => '2024',
                'keting'        => false,
            ]
        );
        $aslab->roles()->sync([$aslabRole->id, $mahasiswaRole->id]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nim_nip'       => '531424004',
                'name'          => 'Admin',
                'password'      => Hash::make('password'),
                'no_wa'         => '081234567894',
                'kelas_jurusan' => 'SI-A',
                'angkatan'      => '2024',
                'keting'        => false,
            ]
        );
        $admin->roles()->sync([$adminRole->id, $aslabRole->id, $mahasiswaRole->id]);
    }
}