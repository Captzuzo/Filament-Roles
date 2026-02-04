<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrangTuaSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = DB::table('siswas')->first();
        if (! $siswa) {
            return;
        }

        DB::table('orang_tuas')->updateOrInsert([
            'siswa_id' => $siswa->id,
            'email' => 'ortu1@eschool.test',
        ], [
            'nama' => 'Orang Tua Satu',
            'no_hp' => '081234567890',
            'hubungan' => 'Ayah',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
