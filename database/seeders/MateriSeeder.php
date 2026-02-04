<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriSeeder extends Seeder
{
    public function run(): void
    {
        $guru = DB::table('gurus')->first();
        $mapel = DB::table('mata_pelajarans')->first();
        $kelas = DB::table('kelas')->first();

        if (! $guru || ! $mapel || ! $kelas) {
            return;
        }

        DB::table('materis')->updateOrInsert([
            'judul' => 'Pengenalan OOP',
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id,
        ], [
            'deskripsi' => 'Dasar-dasar OOP untuk pemrograman',
            'link' => 'https://example.com/oop',
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
