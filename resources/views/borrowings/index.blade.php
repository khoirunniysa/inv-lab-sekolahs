<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Barang - INVEN PRO</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><rect x='3' y='4' width='18' height='12' rx='2'/><rect x='8' y='18' width='8' height='2' rx='1'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div id="sidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/40 z-30 lg:hidden"></div>

    <div class="min-h-screen flex">
        <aside id="ipSidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-60 lg:w-60 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 transition-all duration-200 shrink-0">
            <div class="h-16 px-5 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0">
                    <i class="bi bi-archive"></i>
                </div>
                <div class="whitespace-nowrap">
                    <div class="text-sm font-bold text-blue-600 leading-tight">INVEN PRO</div>
                    <div class="text-[10px] text-slate-500 leading-tight">INVENTARIS LAB KOMPUTER</div>
                </div>
            </div>

            <nav class="px-3 py-3 space-y-1">
                @if($isAdmin)
                    <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Dashboard</a>
                    <a href="{{ route('users.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Manajemen Pengguna</a>
                    <a href="{{ route('items.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Data Barang</a>
                    <a href="{{ route('categories.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Kategori Barang</a>
                    <a href="{{ route('borrowings.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Peminjaman Barang</a>
                @else
                    <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Dashboard</a>
                    <a href="{{ route('borrowings.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Peminjaman Barang</a>
                    <a href="{{ route('items.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Data Barang</a>
                @endif
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.authenticated-header')

            <main class="p-4 sm:p-6 flex-1">
                @if($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-5">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Peminjaman Barang</h1>
                        <p class="text-sm text-slate-500 mt-0.5">
                            {{ $isAdmin ? 'Pengelolaan data peminjaman barang laboratorium komputer.' : 'Daftar peminjaman barang Anda.' }}
                        </p>
                    </div>
                </div>

                @if($isAdmin)
                    <div class="mb-4 flex items-center gap-3">
                        <div class="relative min-w-0 flex-1 sm:w-64 sm:flex-none">
                            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" id="searchInput" data-search-table="borrowingsTable" placeholder="Cari peminjaman"
                                class="w-full pl-8 pr-3 py-1.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        </div>
                        <a href="{{ route('dashboard') }}" aria-label="Kembali"
                            class="ml-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 sm:px-3.5 py-1.5 rounded-lg transition shrink-0">
                            <i class="bi bi-arrow-left"></i>
                            <span class="hidden sm:inline">Kembali</span>
                        </a>
                    </div>
                @endif

                @unless($isAdmin)
                    <div class="mb-4 flex items-center gap-3 w-full">
                        <button type="button" data-open-modal="borrowingModal" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3.5 py-1.5 rounded-lg transition">
                            <i class="bi bi-cart-plus"></i>
                            <span>Tambah Barang</span>
                        </button>
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-sm font-medium text-blue-700">
                            <i class="bi bi-cart3"></i>
                            Keranjang ({{ $cartCount }})
                        </span>
                        <a href="{{ route('dashboard') }}" aria-label="Kembali"
                            class="ml-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 sm:px-3.5 py-1.5 rounded-lg transition shrink-0">
                            <i class="bi bi-arrow-left"></i>
                            <span class="hidden sm:inline">Kembali</span>
                        </a>
                    </div>
                @endunless

                @unless($isAdmin)
                    <section class="mb-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3.5">
                            <div>
                                <h2 class="font-semibold text-slate-900">Keranjang Peminjaman</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Pilih beberapa jenis barang sebelum mengajukan peminjaman.</p>
                            </div>
                        </div>

                        @if($cart !== [])
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="bg-slate-50 text-xs font-semibold text-slate-500">
                                            <th class="px-4 py-2.5">Barang</th>
                                            <th class="px-4 py-2.5">Jumlah</th>
                                            <th class="px-4 py-2.5 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                        @foreach($cart as $itemId => $quantity)
                                            @php($cartItem = $cartItems->get($itemId))
                                            <tr>
                                                <td class="px-4 py-3">{{ $cartItem?->nama_barang ?? 'Barang sudah tidak tersedia' }}</td>
                                                <td class="px-4 py-3">{{ $quantity }}</td>
                                                <td class="px-4 py-3 text-right">
                                                    <div class="inline-flex items-center gap-3">
                                                        @if($cartItem)
                                                            <button type="button"
                                                                data-open-modal="editCartItemModal-{{ $itemId }}"
                                                                title="Edit jumlah"
                                                                aria-label="Edit jumlah {{ $cartItem->nama_barang }}"
                                                                class="text-emerald-600 hover:text-emerald-700">
                                                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                                            </button>
                                                        @endif
                                                        <form action="{{ route('borrowings.cart.destroy', $itemId) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Hapus dari keranjang"
                                                                aria-label="Hapus {{ $cartItem?->nama_barang ?? 'barang dari keranjang' }}"
                                                                class="text-red-600 hover:text-red-700">
                                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @foreach($cart as $itemId => $quantity)
                                @php($cartItem = $cartItems->get($itemId))
                                @if($cartItem)
                                    <div id="editCartItemModal-{{ $itemId }}" class="ip-modal hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true" aria-labelledby="editCartItemTitle-{{ $itemId }}">
                                        <form action="{{ route('borrowings.cart.update', $itemId) }}" method="POST" class="w-full max-w-sm overflow-hidden rounded-2xl bg-white shadow-xl">
                                            @csrf
                                            @method('PATCH')
                                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                                                <h2 id="editCartItemTitle-{{ $itemId }}" class="text-sm font-bold text-slate-900">Ubah Jumlah Barang</h2>
                                                <button type="button" data-close-modal aria-label="Tutup" class="text-slate-400 hover:text-slate-600">
                                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <div class="space-y-3 p-5">
                                                <p class="text-sm text-slate-600">{{ $cartItem->nama_barang }} <span class="text-slate-400">· stok {{ $cartItem->stok }}</span></p>
                                                <div>
                                                    <label for="cartQuantity-{{ $itemId }}" class="mb-1 block text-xs font-semibold text-slate-700">Jumlah</label>
                                                    <input type="number" name="jumlah_pinjam" id="cartQuantity-{{ $itemId }}" value="{{ $quantity }}" min="1" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                                                </div>
                                            </div>
                                            <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-3.5">
                                                <button type="button" data-close-modal class="rounded-lg border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700">Batal</button>
                                                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            @endforeach
                            <form action="{{ route('borrowings.store') }}" method="POST" class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50 px-4 py-3 sm:flex-row sm:items-end sm:justify-between">
                                @csrf
                                <div>
                                    <label for="tanggal_pinjam" class="mb-1 block text-xs font-semibold text-slate-700">Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                                </div>
                                <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                                    <i class="bi bi-send"></i>
                                    Ajukan Peminjaman
                                </button>
                            </form>
                        @else
                            <p class="px-4 py-6 text-center text-sm text-slate-400">Keranjang masih kosong. Tambahkan barang yang ingin dipinjam.</p>
                        @endif
                    </section>
                @endunless

                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table id="{{ $isAdmin ? 'borrowingsTable' : 'studentBorrowingsTable' }}" class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-600 text-white text-xs font-semibold">
                                    <th class="py-3 px-4 whitespace-nowrap">Id</th>
                                    @if($isAdmin)
                                        <th class="py-3 px-4 whitespace-nowrap">Id Pengguna</th>
                                    @endif
                                    <th class="py-3 px-4 whitespace-nowrap">Barang</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Jumlah Pinjam</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Tanggal Pinjam</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Tanggal Kembali</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Status</th>
                                    @if($isAdmin)
                                        <th class="py-3 px-4 whitespace-nowrap">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse($borrowings as $borrowing)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 whitespace-nowrap">{{ str_pad($borrowing->id, 3, '0', STR_PAD_LEFT) }}</td>
                                        @if($isAdmin)
                                            <td class="py-3 px-4 whitespace-nowrap">{{ str_pad($borrowing->user_id, 3, '0', STR_PAD_LEFT) }}</td>
                                        @endif
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->item->nama_barang }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->jumlah_pinjam }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->tanggal_pinjam?->format('d/m/Y') }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            @if($borrowing->status === 'Sudah Dikembalikan')
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Sudah Dikembalikan</span>
                                            @else
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Belum Dikembalikan</span>
                                            @endif
                                        </td>
                                        @if($isAdmin)
                                            <td class="py-3 px-4 whitespace-nowrap">
                                                <div class="inline-flex items-center gap-2">
                                                    @if($borrowing->status !== 'Sudah Dikembalikan')
                                                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium border border-emerald-600 text-emerald-600 hover:bg-emerald-50 rounded-lg">
                                                                Kembalikan
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <button
                                                        type="button"
                                                        data-open-modal="deleteModal"
                                                        data-url="{{ route('borrowings.destroy', $borrowing) }}"
                                                        data-message="Yakin ingin menghapus data peminjaman ini?"
                                                        class="px-2.5 py-1 text-xs font-medium border border-red-600 text-red-600 hover:bg-red-50 rounded-lg"
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr data-search-empty>
                                        <td colspan="{{ $isAdmin ? 8 : 6 }}" class="py-8 px-4 text-center text-sm text-slate-400">Belum ada data peminjaman.</td>
                                    </tr>
                                @endforelse
                                @if($isAdmin && $borrowings->isNotEmpty())
                                    <tr data-search-no-results class="hidden">
                                        <td colspan="8" class="py-8 px-4 text-center text-sm text-slate-400">Peminjaman tidak ditemukan.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <div>Menampilkan {{ $borrowings->firstItem() ?? 0 }}-{{ $borrowings->lastItem() ?? 0 }} dari {{ $borrowings->total() }} data</div>
                        @if ($borrowings->hasPages())
                            <div>{{ $borrowings->onEachSide(1)->links() }}</div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    @unless($isAdmin)
        <div id="borrowingModal" class="ip-modal hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
            <form action="{{ route('borrowings.cart.store') }}" method="POST" class="w-full max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden">
                @csrf
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h5 class="font-bold text-slate-900 text-sm">Tambah Barang ke Keranjang</h5>
                    <button type="button" data-close-modal class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Peminjam</label>
                        <div class="rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-700">{{ auth()->user()->name }}</div>
                    </div>

                    <div>
                        <label for="cart_item_id" class="block text-xs font-semibold text-slate-700 mb-1">Barang</label>
                        <select name="item_id" id="cart_item_id" required class="w-full px-3.5 py-2 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Pilih barang</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_barang }} - stok {{ $item->stok }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cart_jumlah_pinjam" class="block text-xs font-semibold text-slate-700 mb-1">Jumlah</label>
                        <input type="number" name="jumlah_pinjam" id="cart_jumlah_pinjam" value="{{ old('jumlah_pinjam', 1) }}" min="1" required class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" data-close-modal class="px-3.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">Tambah ke Keranjang</button>
                </div>
            </form>
        </div>
    @endunless

    <script src="{{ asset('js/app-layout.js') }}"></script>
    @if($isAdmin)
        @include('items.delete-modal.delete-modal')
        @include('items.script.delete-modal-script')
    @endif
</body>
</html>