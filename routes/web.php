<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Berhasil login.');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
    });

});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    })->name('logout');

    Route::post('/profile/photo', [UserController::class, 'updateProfilePhoto'])->name('profile.photo.update');

    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/items', [ItemController::class, 'index'])
        ->middleware('role:admin,siswa')
        ->name('items.index');
    Route::post('/borrowings', [BorrowingController::class, 'store'])
        ->middleware('role:siswa')
        ->name('borrowings.store');
    Route::post('/borrowings/cart', [BorrowingController::class, 'addToCart'])
        ->middleware('role:siswa')
        ->name('borrowings.cart.store');
    Route::patch('/borrowings/cart/{itemId}', [BorrowingController::class, 'updateCart'])
        ->middleware('role:siswa')
        ->name('borrowings.cart.update')
        ->whereNumber('itemId');
    Route::delete('/borrowings/cart/{itemId}', [BorrowingController::class, 'removeFromCart'])
        ->middleware('role:siswa')
        ->name('borrowings.cart.destroy')
        ->whereNumber('itemId');

    Route::middleware('role:admin')->group(function () {
        Route::resource('items', ItemController::class)->except(['index']);
        Route::get('/users', fn () => view('users.index', ['users' => User::latest()->paginate(10)]))->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
        Route::delete('/borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');
        Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
    });
});
