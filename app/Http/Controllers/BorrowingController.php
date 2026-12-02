<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $isAdmin = $request->user()->role === 'admin';
        $borrowingQuery = Borrowing::with(['user', 'item'])->latest();
        if (! $isAdmin) {
            $borrowingQuery->where('user_id', $request->user()->id);
        }

        $borrowings = $borrowingQuery->paginate(10);
        $items = Item::where('stok', '>', 0)->orderBy('nama_barang')->get();
        $cart = $isAdmin ? [] : $request->session()->get('borrowing_cart', []);
        $cartItems = Item::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cartCount = array_sum($cart);

        return view('borrowings.index', compact('borrowings', 'items', 'isAdmin', 'cart', 'cartItems', 'cartCount'));
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'jumlah_pinjam' => ['required', 'integer', 'min:1'],
        ], [
            'jumlah_pinjam.min' => 'Jumlah peminjaman minimal 1.',
        ]);

        $item = Item::findOrFail($validated['item_id']);
        $cart = $request->session()->get('borrowing_cart', []);
        $quantity = ($cart[$item->id] ?? 0) + (int) $validated['jumlah_pinjam'];

        if ($quantity > $item->stok) {
            throw ValidationException::withMessages([
                'jumlah_pinjam' => 'Jumlah barang melebihi stok yang tersedia.',
            ]);
        }

        $cart[$item->id] = $quantity;
        $request->session()->put('borrowing_cart', $cart);

        return redirect()->route('borrowings.index')->with('success', 'Barang berhasil ditambahkan ke keranjang.');
    }

    public function removeFromCart(Request $request, int $itemId): RedirectResponse
    {
        $cart = $request->session()->get('borrowing_cart', []);
        unset($cart[$itemId]);
        $request->session()->put('borrowing_cart', $cart);

        return redirect()->route('borrowings.index')->with('success', 'Barang berhasil dihapus dari keranjang.');
    }

    public function updateCart(Request $request, int $itemId): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah_pinjam' => ['required', 'integer', 'min:1'],
        ], [
            'jumlah_pinjam.min' => 'Jumlah peminjaman minimal 1.',
        ]);
        $cart = $request->session()->get('borrowing_cart', []);

        if (! is_array($cart) || ! array_key_exists($itemId, $cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Barang tersebut tidak ditemukan di keranjang.',
            ]);
        }

        $item = Item::findOrFail($itemId);
        $quantity = (int) $validated['jumlah_pinjam'];

        if ($quantity > $item->stok) {
            throw ValidationException::withMessages([
                'jumlah_pinjam' => 'Jumlah barang melebihi stok yang tersedia.',
            ]);
        }

        $cart[$item->id] = $quantity;
        $request->session()->put('borrowing_cart', $cart);

        return redirect()->route('borrowings.index')->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['required', 'date'],
        ]);
        $cart = $request->session()->get('borrowing_cart', []);

        if (! is_array($cart) || $cart === []) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang peminjaman masih kosong.',
            ]);
        }

        DB::transaction(function () use ($cart, $validated, $request) {
            $items = Item::whereKey(array_keys($cart))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($items->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada barang di keranjang yang sudah tidak tersedia. Hapus barang tersebut lalu coba lagi.',
                ]);
            }

            foreach ($cart as $itemId => $quantity) {
                $item = $items->get($itemId);

                if (! is_int($quantity) || $quantity < 1 || $item->stok < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok barang di keranjang sudah tidak mencukupi. Perbarui keranjang lalu coba lagi.',
                    ]);
                }
            }

            foreach ($cart as $itemId => $quantity) {
                $item = $items->get($itemId);

                Borrowing::create([
                    'user_id' => $request->user()->id,
                    'item_id' => $item->id,
                    'jumlah_pinjam' => $quantity,
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_kembali' => null,
                    'status' => 'Belum Dikembalikan',
                ]);

                $item->decrement('stok', $quantity);
            }
        });

        $request->session()->forget('borrowing_cart');

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil diajukan.');
    }

    public function return(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status === 'Sudah Dikembalikan') {
            return redirect()->route('borrowings.index')->with('success', 'Barang sudah dikembalikan.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            $item = Item::whereKey($borrowing->item_id)->lockForUpdate()->firstOrFail();

            $borrowing->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => 'Sudah Dikembalikan',
            ]);
            $item->increment('stok', $borrowing->jumlah_pinjam);
        });

        return redirect()->route('borrowings.index')->with('success', 'Barang berhasil dikembalikan.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status !== 'Sudah Dikembalikan') {
                $item = Item::whereKey($borrowing->item_id)->lockForUpdate()->firstOrFail();
                $item->increment('stok', $borrowing->jumlah_pinjam);
            }
            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Data peminjaman berhasil dihapus.')
            ->with('toast_type', 'danger');
    }
}
