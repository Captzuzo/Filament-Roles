<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TugasSeeder extends Seeder
{
    public function run(): void
    {
        $guru = DB::table('gurus')->first();
        $mapel = DB::table('mata_pelajarans')->first();
        $kelas = DB::table('kelas')->first();

        if (! $guru || ! $mapel || ! $kelas) {
            return;
        }

        DB::table('tugas')->updateOrInsert([
            'judul' => 'Latihan OOP 1',
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id,
        ], [
            'deskripsi' => 'Kerjakan soal praktikum OOP pada modul.',
            'deadline' => now()->addDays(7),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
