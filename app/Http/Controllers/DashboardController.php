<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            $studentBorrowings = Borrowing::where('user_id', $user->id);

            return view('student-dashboard', [
                'totalBorrowings' => (clone $studentBorrowings)->count(),
                'activeBorrowings' => (clone $studentBorrowings)
                    ->where('status', 'Belum Dikembalikan')
                    ->count(),
                'returnedBorrowings' => (clone $studentBorrowings)
                    ->where('status', 'Sudah Dikembalikan')
                    ->count(),
                'recentBorrowings' => (clone $studentBorrowings)
                    ->with('item')
                    ->latest()
                    ->take(5)
                    ->get(),
            ]);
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
