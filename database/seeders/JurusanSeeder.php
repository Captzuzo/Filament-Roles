<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jurusan::create([ 'kode' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak']);
        Jurusan::create(['kode' => 'TKJ', 'nama_jurusan' => 'Teknik Komputer dan Jaringan']);
    }
}
