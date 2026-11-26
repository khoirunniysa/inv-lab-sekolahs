<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_only_gets_student_pages_and_sees_only_own_borrowings(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $otherStudent = User::factory()->create(['role' => 'siswa']);
        $item = $this->createItem('Laptop Siswa');
        $otherItem = $this->createItem('Komputer Siswa');
        $otherItem->update(['stok' => 0]);

        Borrowing::create([
            'user_id' => $student->id,
            'item_id' => $item->id,
            'jumlah_pinjam' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'Belum Dikembalikan',
        ]);
        Borrowing::create([
            'user_id' => $otherStudent->id,
            'item_id' => $otherItem->id,
            'jumlah_pinjam' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'Belum Dikembalikan',
        ]);

        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Peminjaman Barang')
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee('Tambah Data');

        $this->get(route('borrowings.index'))->assertOk()
            ->assertSee('Laptop Siswa')
            ->assertDontSee('Komputer Siswa')
            ->assertDontSee('Kembalikan')
            ->assertDontSee('Hapus');

        $this->get(route('items.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('categories.index'))->assertForbidden();
    }

    public function test_student_borrowing_is_always_assigned_to_signed_in_student(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $otherStudent = User::factory()->create(['role' => 'siswa']);
        $item = $this->createItem('Barang untuk dipinjam');

        $response = $this->actingAs($student)->post(route('borrowings.store'), [
            'user_id' => $otherStudent->id,
            'item_id' => $item->id,
            'jumlah_pinjam' => 1,
            'tanggal_pinjam' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('borrowings.index'));
        $this->assertDatabaseHas('borrowings', [
            'user_id' => $student->id,
            'item_id' => $item->id,
        ]);
        $this->assertDatabaseMissing('borrowings', [
            'user_id' => $otherStudent->id,
            'item_id' => $item->id,
        ]);
    }

    public function test_admin_cannot_submit_student_borrowing_and_registration_is_disabled(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $item = $this->createItem('Barang admin');

        $this->actingAs($admin)->post(route('borrowings.store'), [
            'item_id' => $item->id,
            'jumlah_pinjam' => 1,
            'tanggal_pinjam' => now()->toDateString(),
        ])->assertForbidden();

        $this->get('/register')->assertNotFound();
    }

    public function test_login_shows_individual_required_messages_for_empty_credentials(): void
    {
        $this->followingRedirects()
            ->post(route('login'), [])
            ->assertOk()
            ->assertSee('Email wajib diisi.')
            ->assertSee('Password wajib diisi.')
            ->assertSee('text-red-600', false);
    }

    public function test_admin_dashboard_shows_inventory_summary_and_recent_borrowings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'siswa', 'name' => 'Siswa Dashboard']);
        $item = $this->createItem('Komputer Dashboard');
        $item->update(['stok' => 4]);

        Borrowing::create([
            'user_id' => $student->id,
            'item_id' => $item->id,
            'jumlah_pinjam' => 1,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'Belum Dikembalikan',
        ]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Total Barang')
            ->assertSee('Total Stok')
            ->assertSee('Peminjaman Aktif')
            ->assertSee('Siswa Dashboard')
            ->assertSee('Komputer Dashboard')
            ->assertSee('Kelola Pengguna')
            ->assertSee('Tambah Barang');

        $this->get(route('items.index'))->assertOk()
            ->assertSee('Data Barang')
            ->assertSee('Komputer Dashboard');
    }

    public function test_admin_can_create_students_from_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswa.baru@example.com',
            'role' => 'siswa',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ]);

        $response->assertRedirect(route('users.index'));
        $user = User::where('email', 'siswa.baru@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('strong-password', $user->password));
    }

    public function test_forgot_password_sends_reset_notification_and_reset_page_loads(): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => 'siswa']);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
        $notification = Notification::sent($user, ResetPassword::class)->first();

        $this->get(route('password.reset', ['token' => $notification->token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Atur Ulang Kata Sandi');

        $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'reset-password',
            'password_confirmation' => 'reset-password',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('reset-password', $user->fresh()->password));
    }

    private function createItem(string $name): Item
    {
        $category = Category::create(['name' => 'Perangkat']);

        return Item::create([
            'category_id' => $category->id,
            'kode_barang' => 'ITM-'.uniqid(),
            'nama_barang' => $name,
            'stok' => 3,
            'kondisi' => 'baik',
        ]);
    }
}
