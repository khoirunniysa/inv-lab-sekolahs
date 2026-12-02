<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
        $returnedItem = $this->createItem('Mouse Siswa');
        Borrowing::create([
            'user_id' => $student->id,
            'item_id' => $returnedItem->id,
            'jumlah_pinjam' => 1,
            'tanggal_pinjam' => now()->subDays(2)->toDateString(),
            'tanggal_kembali' => now()->toDateString(),
            'status' => 'Sudah Dikembalikan',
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
            ->assertSee('Dashboard Statistik Peminjaman')
            ->assertSee('Total Peminjaman')
            ->assertSee('Peminjaman Barang')
            ->assertDontSee('Komputer Siswa')
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee('Tambah Data')
            ->assertViewHas('totalBorrowings', 2)
            ->assertViewHas('activeBorrowings', 1)
            ->assertViewHas('returnedBorrowings', 1);

        $this->get(route('borrowings.index'))->assertOk()
            ->assertSee('Laptop Siswa')
            ->assertSee('Mouse Siswa')
            ->assertDontSee('Komputer Siswa')
            ->assertDontSee('Kembalikan')
            ->assertDontSee('Hapus');

        $this->get(route('items.index'))->assertOk()
            ->assertSee('Data Barang')
            ->assertSee('Laptop Siswa')
            ->assertDontSee('Tambah Data');
        $this->get(route('items.create'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('categories.index'))->assertForbidden();
    }

    public function test_student_borrowing_is_always_assigned_to_signed_in_student(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $otherStudent = User::factory()->create(['role' => 'siswa']);
        $item = $this->createItem('Barang untuk dipinjam');

        $response = $this->actingAs($student)->post(route('borrowings.cart.store'), [
            'item_id' => $item->id,
            'jumlah_pinjam' => 1,
        ]);

        $response->assertRedirect(route('borrowings.index'));
        $this->post(route('borrowings.store'), [
            'user_id' => $otherStudent->id,
            'tanggal_pinjam' => now()->toDateString(),
        ])->assertRedirect(route('borrowings.index'));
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

        $this->actingAs($admin)
            ->post(route('borrowings.cart.store'), [
                'item_id' => $item->id,
                'jumlah_pinjam' => 1,
            ])->assertForbidden();
        $this->post(route('borrowings.store'), [
            'tanggal_pinjam' => now()->toDateString(),
        ])->assertForbidden();

        $this->get('/register')->assertNotFound();
    }

    public function test_login_shows_individual_required_messages_for_empty_credentials(): void
    {
        $this->from(route('login'))
            ->followingRedirects()
            ->post(route('login'), [])
            ->assertOk()
            ->assertSee('Email wajib diisi.')
            ->assertSee('Password wajib diisi.')
            ->assertSee('text-red-600', false);
    }

    public function test_successful_login_displays_success_toast(): void
    {
        $user = User::factory()->create([
            'email' => 'toast-login@example.com',
            'password' => Hash::make('valid-password'),
        ]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'valid-password',
        ]);

        $response->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Berhasil login.');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-flash-toast', false)
            ->assertSee('Success')
            ->assertSee('Berhasil login.');
    }

    public function test_login_ignores_remember_me_parameter(): void
    {
        $user = User::factory()->create([
            'email' => 'no-remember@example.com',
            'password' => Hash::make('valid-password'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'valid-password',
            'remember' => true,
        ])->assertRedirect(route('dashboard'));

        $this->assertNull($user->fresh()->remember_token);
    }

    public function test_logout_displays_success_toast_on_login_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('logout'));

        $response->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Berhasil logout.');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-flash-toast', false)
            ->assertSee('Success')
            ->assertSee('Berhasil logout.');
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

        $response->assertRedirect(route('users.index'))
            ->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');
        $user = User::where('email', 'siswa.baru@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('strong-password', $user->password));
    }

    public function test_login_page_only_shows_login_and_password_reset_routes_are_unavailable(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('name="remember"', false)
            ->assertDontSee('Ingat saya')
            ->assertDontSee('Lupa kata sandi?');

        $this->get('/forgot-password')->assertNotFound();
        $this->post('/forgot-password')->assertNotFound();
        $this->get('/reset-password/token')->assertNotFound();
        $this->post('/reset-password')->assertNotFound();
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
