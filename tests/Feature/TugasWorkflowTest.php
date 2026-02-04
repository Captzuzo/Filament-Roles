<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use App\Models\Tugas;
use Spatie\Permission\Models\Permission;

class TugasWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // seed permissions used by the workflow
        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);
    }

    public function test_student_can_submit_and_guru_can_grade()
    {
        // create master data
        $kelas = Kelas::create(['nama_kelas' => 'X RPL 1', 'tingkat' => 10, 'jurusan_id' => \DB::table('jurusans')->first()->id]);
        $mapel = \DB::table('mata_pelajarans')->first();
        if (! $mapel) {
            $mapelId = \DB::table('mata_pelajarans')->insertGetId(['kode' => 'TEST-1', 'nama_mapel' => 'Pemrograman Test', 'jurusan_id' => \DB::table('jurusans')->first()->id, 'created_at' => now(), 'updated_at' => now()]);
            $mapel = \DB::table('mata_pelajarans')->where('id', $mapelId)->first();
        }

        $guruUser = User::factory()->create();
        $guru = Guru::create(['user_id' => $guruUser->id, 'nama' => 'Pak Guru', 'email' => $guruUser->email]);

        $siswaUser = User::factory()->create();
        $siswa = Siswa::create(['user_id' => $siswaUser->id, 'nama' => 'Siswa', 'email' => $siswaUser->email, 'kelas_id' => $kelas->id]);

        // give permissions
        $guruUser->givePermissionTo('manage tugas');
        $guruUser->givePermissionTo('grade tugas');
        $siswaUser->givePermissionTo('submit tugas');

        // create tugas
        $tugas = Tugas::create([
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id ?? 1,
            'kelas_id' => $kelas->id,
            'judul' => 'Tugas Test',
            'deskripsi' => 'Kerjakan dengan serius',
            'deadline' => now()->addDay(),
        ]);

        // student submits
        $this->actingAs($siswaUser)
            ->post(route('siswa.tugas.submit', $tugas), [
                'jawaban_teks' => 'Jawaban saya',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tugas_pengumpulans', [
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswa->id,
            'jawaban_teks' => 'Jawaban saya',
        ]);

        $submission = \App\Models\TugasPengumpulan::where('tugas_id', $tugas->id)->where('siswa_id', $siswa->id)->first();
        $this->assertNotNull($submission);

        // guru grades
        $this->actingAs($guruUser)
            ->post(route('guru.tugas.grade', ['submission' => $submission->id]), [
                'nilai' => 85,
            ])
            ->assertStatus(302);

        $this->assertDatabaseHas('tugas_pengumpulans', [
            'id' => $submission->id,
            'nilai' => 85,
        ]);
    }
}
