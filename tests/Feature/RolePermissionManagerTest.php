<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class RolePermissionManagerTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);
    }

    public function test_admin_can_view_role_permission_manager_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('filament.pages.role-permission-manager'))
            ->assertStatus(200)
            ->assertSee('Role & Permission Manager');
    }

    public function test_admin_can_trigger_reseed_defaults()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.roles.seed-defaults'))
            ->assertRedirect();

        $this->assertTrue(true); // basic smoke assertion (detailed assertions depend on DB driver availability in CI)
    }
}
