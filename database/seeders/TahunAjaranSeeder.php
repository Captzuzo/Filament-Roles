<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tahun_ajarans')->updateOrInsert([
            'nama_tahun' => '2025/2026',
        ], [
            'aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('tahun_ajarans')->updateOrInsert([
            'nama_tahun' => '2024/2025',
        ], [
            'aktif' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
