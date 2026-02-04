<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // attach created kelas to RPL jurusan when available (idempotent)
        $jurusan = Jurusan::where('kode', 'RPL')->first() ?? Jurusan::first();
        if (! $jurusan) {
            return;
        }

        $rows = [
            ['nama_kelas' => 'X RPL 1', 'tingkat' => 'X'],
            ['nama_kelas' => 'X RPL 2', 'tingkat' => 'X'],
            ['nama_kelas' => 'X RPL 3', 'tingkat' => 'X'],
            ['nama_kelas' => 'XI RPL 1', 'tingkat' => 'XI'],
            ['nama_kelas' => 'XI RPL 2', 'tingkat' => 'XI'],
            ['nama_kelas' => 'XI RPL 3', 'tingkat' => 'XI'],
            ['nama_kelas' => 'XII RPL 1', 'tingkat' => 'XII'],
            ['nama_kelas' => 'XII RPL 2', 'tingkat' => 'XII'],
            ['nama_kelas' => 'XII RPL 3', 'tingkat' => 'XII'],
        ];

        foreach ($rows as $r) {
            Kelas::updateOrCreate(
                ['nama_kelas' => $r['nama_kelas'], 'jurusan_id' => $jurusan->id],
                ['tingkat' => $r['tingkat'], 'jurusan_id' => $jurusan->id, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
