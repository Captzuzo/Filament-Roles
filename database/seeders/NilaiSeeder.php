<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = DB::table('siswas')->first();
        $mapel = DB::table('mata_pelajarans')->first();
        $semester = DB::table('semesters')->first();

        if (! $siswa || ! $mapel || ! $semester) {
            return;
        }

        DB::table('nilais')->updateOrInsert([
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapel->id,
            'semester_id' => $semester->id,
        ], [
            'nilai_tugas' => 85,
            'nilai_ujian' => 80,
            'total' => 83,
            'huruf' => 'B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
