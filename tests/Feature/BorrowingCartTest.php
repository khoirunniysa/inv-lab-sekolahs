<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_checkout_multiple_item_types_from_the_cart(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $laptop = $this->createItem('Laptop', 5);
        $mouse = $this->createItem('Mouse', 3);

        $this->actingAs($student)
            ->post(route('borrowings.cart.store'), ['item_id' => $laptop->id, 'jumlah_pinjam' => 1])
            ->assertRedirect(route('borrowings.index'));
        $this->post(route('borrowings.cart.store'), ['item_id' => $laptop->id, 'jumlah_pinjam' => 1])
            ->assertRedirect(route('borrowings.index'));
        $this->post(route('borrowings.cart.store'), ['item_id' => $mouse->id, 'jumlah_pinjam' => 1])
            ->assertRedirect(route('borrowings.index'));
        $this->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Keranjang Peminjaman')
            ->assertSee('Laptop')
            ->assertSee('Mouse');

        $this->post(route('borrowings.store'), ['tanggal_pinjam' => '2026-12-02'])
            ->assertRedirect(route('borrowings.index'))
            ->assertSessionHas('success', 'Peminjaman berhasil diajukan.')
            ->assertSessionMissing('borrowing_cart');

        $this->assertDatabaseCount('borrowings', 2);
        $this->assertDatabaseHas('borrowings', [
            'user_id' => $student->id,
            'item_id' => $laptop->id,
            'jumlah_pinjam' => 2,
        ]);
        $this->assertDatabaseHas('borrowings', [
            'user_id' => $student->id,
            'item_id' => $mouse->id,
            'jumlah_pinjam' => 1,
        ]);
        $borrowings = Borrowing::orderBy('item_id')->get();
        $this->assertSame('2026-12-02', $borrowings[0]->tanggal_pinjam->toDateString());
        $this->assertSame('2026-12-02', $borrowings[1]->tanggal_pinjam->toDateString());
        $this->assertSame(3, $laptop->fresh()->stok);
        $this->assertSame(2, $mouse->fresh()->stok);
    }

    public function test_student_can_remove_a_type_of_item_from_the_cart(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $laptop = $this->createItem('Laptop');
        $mouse = $this->createItem('Mouse');
        $this->actingAs($student);

        $this->post(route('borrowings.cart.store'), ['item_id' => $laptop->id, 'jumlah_pinjam' => 1]);
        $this->post(route('borrowings.cart.store'), ['item_id' => $mouse->id, 'jumlah_pinjam' => 1]);

        $this->delete(route('borrowings.cart.destroy', $laptop->id))
            ->assertRedirect(route('borrowings.index'))
            ->assertSessionHas('borrowing_cart', [$mouse->id => 1]);
        $this->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Keranjang (1)')
            ->assertSee('Mouse');
    }

    public function test_student_can_edit_item_quantity_and_the_cart_shows_edit_and_delete_icons(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $item = $this->createItem('Laptop', 5);
        $this->actingAs($student);
        $this->post(route('borrowings.cart.store'), ['item_id' => $item->id, 'jumlah_pinjam' => 2]);

        $this->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('bi-pencil-square', false)
            ->assertSee('bi-trash', false)
            ->assertSee('Ubah Jumlah Barang');

        $this->patch(route('borrowings.cart.update', $item->id), ['jumlah_pinjam' => 3])
            ->assertRedirect(route('borrowings.index'))
            ->assertSessionHas('borrowing_cart', [$item->id => 3]);
        $this->patch(route('borrowings.cart.update', $item->id), ['jumlah_pinjam' => 6])
            ->assertRedirectBackWithErrors(['jumlah_pinjam'])
            ->assertSessionHas('borrowing_cart', [$item->id => 3]);
    }

    public function test_student_cannot_add_more_units_than_available_stock(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $item = $this->createItem('Laptop', 3);

        $this->actingAs($student)
            ->post(route('borrowings.cart.store'), ['item_id' => $item->id, 'jumlah_pinjam' => 2])
            ->assertRedirect(route('borrowings.index'));
        $this->post(route('borrowings.cart.store'), ['item_id' => $item->id, 'jumlah_pinjam' => 2])
            ->assertRedirectBackWithErrors(['jumlah_pinjam'])
            ->assertSessionHas('borrowing_cart', [$item->id => 2]);

        $this->assertDatabaseCount('borrowings', 0);
    }

    public function test_checkout_keeps_the_cart_and_does_not_partially_borrow_when_stock_changes(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);
        $laptop = $this->createItem('Laptop', 5);
        $mouse = $this->createItem('Mouse', 3);
        $this->actingAs($student);

        $this->post(route('borrowings.cart.store'), ['item_id' => $laptop->id, 'jumlah_pinjam' => 2]);
        $this->post(route('borrowings.cart.store'), ['item_id' => $mouse->id, 'jumlah_pinjam' => 1]);
        $mouse->update(['stok' => 0]);

        $this->post(route('borrowings.store'), ['tanggal_pinjam' => '2026-12-02'])
            ->assertRedirectBackWithErrors(['cart'])
            ->assertSessionHas('borrowing_cart', [$laptop->id => 2, $mouse->id => 1]);

        $this->assertDatabaseCount('borrowings', 0);
        $this->assertSame(5, $laptop->fresh()->stok);
        $this->assertSame(0, $mouse->fresh()->stok);
    }

    private function createItem(string $name, int $stock = 3): Item
    {
        $category = Category::create(['name' => 'Perangkat']);

        return Item::create([
            'category_id' => $category->id,
            'kode_barang' => 'ITM-'.uniqid(),
            'nama_barang' => $name,
            'stok' => $stock,
            'kondisi' => 'baik',
        ]);
    }
}
