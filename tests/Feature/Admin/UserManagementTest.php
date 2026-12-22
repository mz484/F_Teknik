<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_receives_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.users.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_update_another_users_role(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $editor), ['role' => User::ROLE_ADMIN])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $editor->id,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_editor_cannot_update_a_users_role(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->patch(route('admin.users.role.update', $target), ['role' => User::ROLE_ADMIN])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'role' => User::ROLE_EDITOR,
        ]);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $admin), ['role' => User::ROLE_EDITOR])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_role_must_be_one_of_the_allowed_values(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.role.update', $editor), ['role' => 'superadmin'])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $editor->id,
            'role' => User::ROLE_EDITOR,
        ]);
    }
}
