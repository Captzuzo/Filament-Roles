<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UjianSeeder extends Seeder
{
    public function run(): void
    {
        $guru = DB::table('gurus')->first();
        $mapel = DB::table('mata_pelajarans')->first();
        $kelas = DB::table('kelas')->first();

        if (! $guru || ! $mapel || ! $kelas) {
            return;
        }

        DB::table('ujians')->updateOrInsert([
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id,
            'judul' => 'Ujian Tengah Semester - PBO',
        ], [
            'durasi' => 90,
            'mulai' => now()->addDays(3),
            'selesai' => now()->addDays(3)->addMinutes(90),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
