<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - INVEN PRO</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><rect x='3' y='4' width='18' height='12' rx='2'/><rect x='8' y='18' width='8' height='2' rx='1'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-slate-100 text-slate-800 antialiased">
    <div id="sidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/40 z-30 lg:hidden"></div>

    <div class="min-h-screen flex">
        <aside id="ipSidebar"
            class="fixed lg:static inset-y-0 left-0 z-40 w-60 lg:w-60 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 transition-all duration-200 shrink-0">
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
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Dashboard</a>
                    <a href="{{ route('users.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Manajemen
                        Pengguna</a>
                    <a href="{{ route('items.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Data
                        Barang</a>
                    <a href="{{ route('categories.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Kategori
                        Barang</a>
                    <a href="{{ route('borrowings.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Peminjaman
                        Barang</a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-600' }} whitespace-nowrap">Dashboard</a>
                    <a href="{{ route('borrowings.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Peminjaman
                        Barang</a>
                    <a href="{{ route('items.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('items.index') ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-600' }} whitespace-nowrap">Data
                        Barang</a>
                @endif
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.authenticated-header')

            <main class="p-4 sm:p-6 flex-1">
                <h1 class="text-2xl font-bold text-slate-900">
                    Data Barang</h1>
                <p class="text-sm text-slate-500 mt-0.5 mb-5">
                    {{ auth()->user()->role === 'admin' ? 'Pengelompokan dan pengelolaan data barang laboratorium komputer.' : 'Lihat ketersediaan barang laboratorium komputer.' }}
                </p>

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <div class="relative min-w-0 flex-1 sm:w-64 sm:flex-none">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="searchInput" placeholder="Search"
                            class="w-full pl-8 pr-3 py-1.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('items.create') }}"
                            class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3.5 py-1.5 rounded-lg transition">
                            <i class="bi bi-plus-circle"></i>
                            <span>Tambah Data</span>
                        </a>
                    @endif

                    <a href="{{ route('dashboard') }}" aria-label="Kembali"
                        class="ml-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 sm:px-3.5 py-1.5 rounded-lg transition shrink-0">
                        <i class="bi bi-arrow-left"></i>
                        <span class="hidden sm:inline">Kembali</span>
                    </a>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table id="itemsTable" class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-600 text-white text-xs font-semibold">
                                    <th class="py-3 px-4 whitespace-nowrap">Id</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Id Kategori</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Kode Barang</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Nama Barang</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Stok</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Kondisi</th>
                                    @if (auth()->user()->role === 'admin')
                                        <th class="py-3 px-4 whitespace-nowrap text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse($items as $item)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            {{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            {{ str_pad($item->category_id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->kode_barang }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->nama_barang }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $item->stok }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ ucfirst($item->kondisi) }}</td>
                                        @if (auth()->user()->role === 'admin')
                                            <td class="py-3 px-4 whitespace-nowrap text-center">
                                                <div class="inline-flex items-center gap-3">
                                                    <a href="{{ route('items.edit', $item->id) }}"
                                                        class="text-emerald-600 hover:text-emerald-700" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <button type="button" data-open-modal="deleteModal"
                                                        data-url="{{ route('items.destroy', $item->id) }}"
                                                        class="text-red-600 hover:text-red-700" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                            class="py-8 px-4 text-center text-sm text-slate-400">
                                            Belum ada data barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div
                        class="px-4 py-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <div>Menampilkan {{ $items->firstItem() ?? 0 }}-{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} data</div>
                        @if ($items->hasPages())
                            <div>{{ $items->onEachSide(1)->links() }}</div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app-layout.js') }}"></script>
    @if (auth()->user()->role === 'admin')
        @include('items.delete-modal.delete-modal')
        @include('items.script.delete-modal-script')
    @endif
</body>

</html>
