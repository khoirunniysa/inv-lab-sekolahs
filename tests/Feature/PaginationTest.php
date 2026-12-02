<?php

namespace Tests\Feature;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_listing_pages_display_ten_records_and_allow_navigation_to_the_next_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $categories = [];
        for ($index = 1; $index <= 11; $index++) {
            $categories[] = Category::create(['name' => 'Kategori '.$index]);
        }

        $items = [];
        for ($index = 1; $index <= 11; $index++) {
            $items[] = Item::create([
                'category_id' => $categories[0]->id,
                'kode_barang' => 'ITEM-'.$index,
                'nama_barang' => 'Barang '.$index,
                'stok' => 1,
                'kondisi' => 'baik',
            ]);
        }

        $students = User::factory()->count(10)->create(['role' => 'siswa']);
        for ($index = 1; $index <= 11; $index++) {
            Borrowing::create([
                'user_id' => $students[0]->id,
                'item_id' => $items[0]->id,
                'jumlah_pinjam' => 1,
                'tanggal_pinjam' => now()->toDateString(),
                'status' => 'Belum Dikembalikan',
            ]);
        }

        $listingPages = [
            ['items', route('items.index'), route('items.index', ['page' => 2]), 11],
            ['categories', route('categories.index'), route('categories.index', ['page' => 2]), 11],
            ['borrowings', route('borrowings.index'), route('borrowings.index', ['page' => 2]), 11],
            ['users', route('users.index'), route('users.index', ['page' => 2]), 11],
        ];

        foreach ($listingPages as [$viewKey, $firstPageUrl, $secondPageUrl, $total]) {
            $firstPage = $this->get($firstPageUrl);
            $this->assertPaginatorPage($firstPage, $viewKey, 1, 10, $total);
            $firstPage->assertSee('page=2', false);

            $secondPage = $this->get($secondPageUrl);
            $this->assertPaginatorPage($secondPage, $viewKey, 2, 1, $total);
        }
    }

    private function assertPaginatorPage(
        TestResponse $response,
        string $viewKey,
        int $currentPage,
        int $expectedCount,
        int $expectedTotal
    ): void {
        $response->assertOk()->assertViewHas($viewKey, function (LengthAwarePaginator $paginator) use (
            $currentPage,
            $expectedCount,
            $expectedTotal
        ): bool {
            $this->assertSame(10, $paginator->perPage());
            $this->assertSame($currentPage, $paginator->currentPage());
            $this->assertSame($expectedCount, $paginator->count());
            $this->assertSame($expectedTotal, $paginator->total());

            return true;
        });
    }
}
