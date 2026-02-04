<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SUPERADMIN
        $superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@eschool.test',
            'password' => Hash::make('password'),
        ]);
        $superadmin->assignRole('superadmin');

        // GURU
        $guruUser = User::create([
            'name' => 'Guru Demo',
            'email' => 'guru@eschool.test',
            'password' => Hash::make('password'),
        ]);
        $guruUser->assignRole('guru');

        Guru::create([
            'user_id' => $guruUser->id,
            'nip' => '198001012025',
            'nama' => 'Guru Demo',
            'email' => 'guru@eschool.test'
        ]);

        // SISWA
        $siswaUser = User::create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@eschool.test',
            'password' => Hash::make('password'),
        ]);
        $siswaUser->assignRole('siswa');

        Siswa::create([
            'user_id' => $siswaUser->id,
            'nis' => '2025001',
            'nama' => 'Siswa Demo',
            'kelas_id' => 1,
            'jurusan_id' => 1,
            'jenis_kelamin' => 'L'
        ]);
    }
}
