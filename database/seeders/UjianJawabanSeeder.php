<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UjianJawabanSeeder extends Seeder
{
    public function run(): void
    {
        $ujian = DB::table('ujians')->first();
        $siswa = DB::table('siswas')->first();
        $soal = DB::table('bank_soals')->where('tipe_soal', 'pg')->first();

        if (! $ujian || ! $siswa || ! $soal) {
            return;
        }

        DB::table('ujian_jawabans')->updateOrInsert([
            'ujian_id' => $ujian->id,
            'siswa_id' => $siswa->id,
            'bank_soal_id' => $soal->id,
        ], [
            'jawaban' => 'D',
            'benar' => ($soal->jawaban_benar === 'D'),
            'skor' => ($soal->jawaban_benar === 'D') ? $soal->bobot : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
