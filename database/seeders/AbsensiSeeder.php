<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = DB::table('siswas')->first();
        if (! $siswa) {
            return;
        }

        $dates = [now()->subDays(2)->toDateString(), now()->subDays(1)->toDateString(), now()->toDateString()];

        foreach ($dates as $d) {
            DB::table('absensis')->updateOrInsert([
                'siswa_id' => $siswa->id,
                'tanggal' => $d,
            ], [
                'status' => 'hadir',
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
