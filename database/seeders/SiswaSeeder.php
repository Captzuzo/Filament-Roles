<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Siswa Satu', 'email' => 'siswa1@eschool.test', 'nis' => '2025002', 'kelas_id' => 1, 'jurusan_id' => 1],
            ['name' => 'Siswa Dua', 'email' => 'siswa2@eschool.test', 'nis' => '2025003', 'kelas_id' => 1, 'jurusan_id' => 1],
        ];

        foreach ($students as $s) {
            $user = User::firstOrCreate(
                ['email' => $s['email']],
                ['name' => $s['name'], 'password' => Hash::make('password')]
            );

            $user->assignRole('siswa');

            Siswa::firstOrCreate(
                ['nis' => $s['nis']],
                ['user_id' => $user->id, 'nama' => $s['name'], 'kelas_id' => $s['kelas_id'], 'jurusan_id' => $s['jurusan_id'], 'jenis_kelamin' => 'L']
            );
        }
    }
}
