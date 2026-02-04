<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Tugas;
use App\Models\User;

class LivewireTugasSubmitTest extends TestCase
{
    use RefreshDatabase;

    public function test_livewire_component_renders_and_submits()
    {
        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);

        $user = User::factory()->create();
        $user->assignRole('siswa');

        $kelasId = \DB::table('kelas')->insertGetId(['nama_kelas' => 'X RPL B', 'tingkat' => 10, 'jurusan_id' => \DB::table('jurusans')->first()->id, 'created_at' => now(), 'updated_at' => now()]);

        $tugas = Tugas::create([
            'guru_id' => \DB::table('gurus')->first()->id,
            'mapel_id' => \DB::table('mata_pelajarans')->first()->id,
            'kelas_id' => $kelasId,
            'judul' => 'Livewire Test',
            'deskripsi' => 'desc',
            'deadline' => now()->addDay(),
        ]);

        $this->actingAs($user)
            ->get(route('siswa.tugas.show', $tugas))
            ->assertStatus(200)
            ->assertSeeLivewire('tugas-submit');
    }
}
