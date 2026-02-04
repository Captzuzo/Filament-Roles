<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TugasPengumpulanSeeder extends Seeder
{
    public function run(): void
    {
        $tugas = DB::table('tugas')->first();
        $siswa = DB::table('siswas')->first();

        if (! $tugas || ! $siswa) {
            return;
        }

        DB::table('tugas_pengumpulans')->updateOrInsert([
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswa->id,
        ], [
            'jawaban_teks' => 'Jawaban demo siswa.',
            'nilai' => 85,
            'dikumpulkan_pada' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
