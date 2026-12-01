<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - INVEN PRO</title>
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
                <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Dashboard</a>
                <a href="{{ route('borrowings.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Peminjaman Barang</a>
                <a href="{{ route('items.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Data Barang</a>
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.authenticated-header')

            <main class="p-4 sm:p-6 flex-1">
                <h1 class="text-2xl font-bold text-slate-900">Dashboard Statistik Peminjaman</h1>
                <p class="text-sm text-slate-500 mt-0.5 mb-5">Ringkasan peminjaman barang Anda.</p>

                <section class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
                    <article class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-clipboard-data text-lg"></i>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Total Peminjaman</p>
                                <p class="text-xl font-bold text-slate-900">{{ $totalBorrowings }}</p>
                            </div>
                        </div>
                    </article>
                    <article class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-arrow-left-right text-lg"></i>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Sedang Dipinjam</p>
                                <p class="text-xl font-bold text-slate-900">{{ $activeBorrowings }}</p>
                            </div>
                        </div>
                    </article>
                    <article class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-check2-circle text-lg"></i>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Sudah Dikembalikan</p>
                                <p class="text-xl font-bold text-slate-900">{{ $returnedBorrowings }}</p>
                            </div>
                        </div>
                    </article>
                </section>

                <section class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-4 sm:px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-semibold text-slate-900">Riwayat Peminjaman Terbaru</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Lima peminjaman terakhir Anda.</p>
                        </div>
                        <a href="{{ route('borrowings.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 whitespace-nowrap">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs font-semibold">
                                    <th class="py-3 px-4 whitespace-nowrap">Barang</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Jumlah</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Tanggal Pinjam</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Tanggal Kembali</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse($recentBorrowings as $borrowing)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->item?->nama_barang ?? '-' }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->jumlah_pinjam }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $borrowing->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $borrowing->status === 'Sudah Dikembalikan' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $borrowing->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 px-4 text-center text-sm text-slate-400">Belum ada data peminjaman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app-layout.js') }}"></script>
</body>
</html>
