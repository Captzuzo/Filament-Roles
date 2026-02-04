<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $jurusanRpl = DB::table('jurusans')->where('kode', 'RPL')->first();
        $jurusanTkj = DB::table('jurusans')->where('kode', 'TKJ')->first();

        if ($jurusanRpl) {
            DB::table('mata_pelajarans')->updateOrInsert(
                ['kode' => 'RPL-PAK'],
                ['nama_mapel' => 'Praktik Aplikasi Komputer', 'jurusan_id' => $jurusanRpl->id, 'created_at' => now(), 'updated_at' => now()]
            );

            DB::table('mata_pelajarans')->updateOrInsert(
                ['kode' => 'RPL-PBO'],
                ['nama_mapel' => 'Pemrograman Berorientasi Objek', 'jurusan_id' => $jurusanRpl->id, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        if ($jurusanTkj) {
            DB::table('mata_pelajarans')->updateOrInsert(
                ['kode' => 'TKJ-JAR'],
                ['nama_mapel' => 'Jaringan Komputer', 'jurusan_id' => $jurusanTkj->id, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
