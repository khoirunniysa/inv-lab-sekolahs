<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_list_renders_edit_and_delete_actions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk()
            ->assertSee('Password')
            ->assertSee('data-search-table="usersTable"', false)
            ->assertSee('id="usersTable"', false)
            ->assertSee('data-search-no-results', false)
            ->assertSee('data-open-modal="createUserModal"', false)
            ->assertSee('Password Baru')
            ->assertSee('(opsional)')
            ->assertSee('&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;', false)
            ->assertSee('data-toggle-password="password'.$user->id.'"', false)
            ->assertSee('data-toggle-password="passwordConfirmation'.$user->id.'"', false)
            ->assertSee('data-open-modal="editUser'.$user->id.'"', false)
            ->assertSee(route('users.update', $user), false)
            ->assertSee(route('users.destroy', $user), false);
    }

    public function test_user_can_be_updated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'siswa']);
        $originalPasswordHash = $user->password;

        $response = $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success', 'Data pengguna berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'role' => 'admin',
        ]);
        $this->assertSame($originalPasswordHash, $user->fresh()->password);
    }

    public function test_user_password_can_be_changed_without_storing_plaintext(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'siswa',
            'password' => 'new-secret-password',
            'password_confirmation' => 'new-secret-password',
        ]);

        $response->assertRedirect(route('users.index'));
        $user->refresh();
        $this->assertNotSame('new-secret-password', $user->password);
        $this->assertTrue(Hash::check('new-secret-password', $user->password));
    }

    public function test_edit_form_only_offers_admin_and_siswa_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $legacyUser = User::factory()->create(['role' => 'peminjam']);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertOk()
            ->assertSee('<option value="admin"', false)
            ->assertSee('<option value="siswa"', false)
            ->assertDontSee('<option value="peminjam"', false);
    }

    public function test_peminjam_role_cannot_be_submitted_as_an_edit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'peminjam',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'siswa',
        ]);
    }

    public function test_user_can_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($admin)->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success', 'Data pengguna berhasil dihapus.')
            ->assertSessionHas('toast_type', 'danger');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
