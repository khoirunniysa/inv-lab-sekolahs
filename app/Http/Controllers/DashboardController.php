<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            $items = Item::with('category')->latest()->get();

            return view('items.index', compact('items'));
        }

        return view('dashboard', [
            'totalItems' => Item::count(),
            'totalStock' => Item::sum('stok'),
            'totalCategories' => Category::count(),
            'totalStudents' => User::where('role', 'siswa')->count(),
            'activeBorrowings' => Borrowing::where('status', 'Belum Dikembalikan')->count(),
            'recentBorrowings' => Borrowing::with(['user', 'item'])->latest()->take(5)->get(),
        ]);
    }
}
