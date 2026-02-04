<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = DB::table('tahun_ajarans')->where('nama_tahun', '2025/2026')->first();
        if (! $tahun) {
            return;
        }

        DB::table('semesters')->updateOrInsert([
            'tahun_ajaran_id' => $tahun->id,
            'nama_semester' => 'Ganjil',
        ], [
            'aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('semesters')->updateOrInsert([
            'tahun_ajaran_id' => $tahun->id,
            'nama_semester' => 'Genap',
        ], [
            'aktif' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
