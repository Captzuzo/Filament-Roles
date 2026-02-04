<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Ani Susanti', 'email' => 'ani@eschool.test', 'nip' => '198512345678'],
            ['name' => 'Budi Santoso', 'email' => 'budi@eschool.test', 'nip' => '198612345679'],
            ['name' => 'Citra Dewi', 'email' => 'citra@eschool.test', 'nip' => '198712345680'],
        ];

        foreach ($teachers as $t) {
            $user = User::firstOrCreate(
                ['email' => $t['email']],
                ['name' => $t['name'], 'password' => Hash::make('password')]
            );

            $user->assignRole('guru');

            Guru::firstOrCreate(
                ['email' => $t['email']],
                ['user_id' => $user->id, 'nip' => $t['nip'], 'nama' => $t['name']]
            );
        }
    }
}
