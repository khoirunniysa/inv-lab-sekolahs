<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $isAdmin = Auth::user()->role === 'admin';
        $borrowingQuery = Borrowing::with(['user', 'item'])->latest();
        if (! $isAdmin) {
            $borrowingQuery->where('user_id', Auth::id());
        }

        $borrowings = $borrowingQuery->paginate(10);
        $items = Item::where('stok', '>', 0)->orderBy('nama_barang')->get();

        return view('borrowings.index', compact('borrowings', 'items', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'jumlah_pinjam' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);
        $validated['user_id'] = $request->user()->id;

        DB::transaction(function () use ($validated) {
            $item = Item::whereKey($validated['item_id'])->lockForUpdate()->firstOrFail();

            if ($item->stok < $validated['jumlah_pinjam']) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => 'Stok barang tidak mencukupi untuk peminjaman.',
                ]);
            }

            Borrowing::create([
                ...$validated,
                'tanggal_kembali' => null,
                'status' => 'Belum Dikembalikan',
            ]);

            $item->decrement('stok', $validated['jumlah_pinjam']);
        });

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    public function return(Borrowing $borrowing)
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

    public function destroy(Borrowing $borrowing)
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
