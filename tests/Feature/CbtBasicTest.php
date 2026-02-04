<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\BankSoal;
use App\Models\Ujian;

class CbtBasicTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_take_and_autograde_mcq()
    {
        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);

        $guruUser = User::factory()->create();
        $guruUser->assignRole('guru');

        $siswaUser = User::factory()->create();
        $siswaUser->assignRole('siswa');

        $kelasId = \DB::table('kelas')->insertGetId(['nama_kelas' => 'XI RPL', 'tingkat' => 11, 'jurusan_id' => \DB::table('jurusans')->first()->id, 'created_at' => now(), 'updated_at' => now()]);

        $mapelId = \DB::table('mata_pelajarans')->first()->id;

        // create a bank soal (MCQ)
        $soalId = \DB::table('bank_soals')->insertGetId([
            'guru_id' => \DB::table('gurus')->first()->id,
            'mapel_id' => $mapelId,
            'tipe_soal' => 'pg',
            'pertanyaan' => '2+2 sama dengan?',
            'opsi_a' => '3',
            'opsi_b' => '4',
            'opsi_c' => '5',
            'opsi_d' => null,
            'jawaban_benar' => '4',
            'bobot' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $ujianId = \DB::table('ujians')->insertGetId([
            'guru_id' => \DB::table('gurus')->first()->id,
            'mapel_id' => $mapelId,
            'kelas_id' => $kelasId,
            'judul' => 'Ujian Test',
            'durasi' => 30,
            'mulai' => now()->subMinutes(5),
            'selesai' => now()->addMinutes(25),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \DB::table('ujian_soals')->insert(['ujian_id' => $ujianId, 'bank_soal_id' => $soalId]);

        $this->actingAs($siswaUser)
            ->post(route('siswa.ujian.submit', ['ujian' => $ujianId]), ['answers' => [$soalId => '4']])
            ->assertRedirect();

        $this->assertDatabaseHas('ujian_jawabans', [
            'ujian_id' => $ujianId,
            'bank_soal_id' => $soalId,
            'jawaban' => '4',
            'benar' => 1,
        ]);
    }
}
