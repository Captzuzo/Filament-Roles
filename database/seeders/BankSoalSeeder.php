<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankSoalSeeder extends Seeder
{
    public function run(): void
    {
        $guru = DB::table('gurus')->first();
        $mapel = DB::table('mata_pelajarans')->first();

        if (! $guru || ! $mapel) {
            return;
        }

        DB::table('bank_soals')->updateOrInsert([
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'pertanyaan' => 'Apa itu enkapsulasi dalam OOP?',
        ], [
            'tipe_soal' => 'essay',
            'jawaban_benar' => null,
            'bobot' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('bank_soals')->updateOrInsert([
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'pertanyaan' => 'Manakah yang bukan prinsip OOP?\nA. Encapsulation\nB. Inheritance\nC. Polymorphism\nD. Compilation',
        ], [
            'tipe_soal' => 'pg',
            'opsi_a' => 'Encapsulation',
            'opsi_b' => 'Inheritance',
            'opsi_c' => 'Polymorphism',
            'opsi_d' => 'Compilation',
            'jawaban_benar' => 'D',
            'bobot' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
