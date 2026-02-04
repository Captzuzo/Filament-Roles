<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Tugas;
use App\Models\Kelas;

class AdminTugasPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);
    }

    public function test_admin_can_access_tugas_crud_pages()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $kelasId = \DB::table('kelas')->insertGetId(['nama_kelas' => 'X RPL A', 'tingkat' => 10, 'jurusan_id' => \DB::table('jurusans')->first()->id, 'created_at' => now(), 'updated_at' => now()]);

        $tugas = Tugas::create([
            'guru_id' => \DB::table('gurus')->first()->id,
            'mapel_id' => \DB::table('mata_pelajarans')->first()->id,
            'kelas_id' => $kelasId,
            'judul' => 'Admin Access Test',
            'deskripsi' => 'Test',
            'deadline' => now()->addDay(),
        ]);

        $this->actingAs($admin)
            ->get(route('filament.resources.tugass.index'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get(route('filament.resources.tugass.create'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get(route('filament.resources.tugass.edit', ['record' => $tugas->id]))
            ->assertStatus(200);
    }
}
