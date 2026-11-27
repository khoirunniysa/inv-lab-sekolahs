<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang - INVEN PRO</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><rect x='3' y='4' width='18' height='12' rx='2'/><rect x='8' y='18' width='8' height='2' rx='1'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div id="sidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/40 z-30 lg:hidden"></div>

    <div class="min-h-screen flex">
        <aside id="ipSidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-60 lg:w-60 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 transition-all duration-200 shrink-0">
            <div class="h-16 px-5 border-b border-slate-200 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0">
                    <i class="bi bi-archive"></i>
                </div>
                <div class="whitespace-nowrap">
                    <div class="text-sm font-bold text-blue-600 leading-tight">INVEN PRO</div>
                    <div class="text-[10px] text-slate-500 leading-tight">INVENTARIS LAB KOMPUTER</div>
                </div>
            </div>

            <nav class="px-3 py-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Dashboard</a>
                <a href="{{ route('users.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Manajemen Pengguna</a>
                <a href="{{ route('items.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Data Barang</a>
                <a href="{{ route('categories.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Kategori Barang</a>
                <a href="{{ route('borrowings.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Peminjaman Barang</a>
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.authenticated-header')

            <main class="p-4 sm:p-6 flex-1">
                <h1 class="text-2xl font-bold text-slate-900 mb-5">Tambah Data Barang</h1>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 shadow-sm">
                    <div class="flex items-center gap-2 pb-3.5 mb-6 border-b border-slate-100 text-sm font-semibold text-slate-800">
                        <i class="bi bi-list-ul text-blue-600"></i>
                        <span>Data Item Inventaris (Tabel: items)</span>
                    </div>

                    @if($errors->any())
                        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('items.store') }}" method="POST" novalidate data-validate-form>
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="category_id" class="text-xs font-semibold text-slate-700">
                                        Kategori (category_id) <span class="text-red-500">*</span>
                                    </label>
                                    <span class="text-[11px] text-slate-400">Foreign Key</span>
                                </div>
                                <select
                                    name="category_id"
                                    id="category_id"
                                    required
                                    aria-describedby="category_id-error" data-validation-input
                                    data-validation-label="Kategori"
                                    class="w-full px-3.5 py-2 text-sm bg-white border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 {{ $errors->has('category_id') ? 'border-red-500' : 'border-slate-300' }}"
                                >
                                    <option value="">Pilih kategori perangkat...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="category_id-error" data-validation-error="category_id" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $errors->has('category_id') ? '' : 'hidden' }}">
                                    @error('category_id')
                                        {{ $message }}
                                    @enderror
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">ID relasi kategori master barang laboratorium.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="kode_barang" class="text-xs font-semibold text-slate-700">
                                        Kode Barang (kode_barang) <span class="text-red-500">*</span>
                                    </label>
                                    <button type="button" id="btnAutoCode" class="text-xs text-blue-600 hover:underline inline-flex items-center gap-1">
                                        <i class="bi bi-arrow-repeat"></i>
                                        <span>Auto-generate</span>
                                    </button>
                                </div>
                                <input
                                    type="text"
                                    name="kode_barang"
                                    id="kode_barang"
                                    value="{{ old('kode_barang') }}"
                                    placeholder="BRG-01" maxlength="25"
                                    required
                                    aria-describedby="kode_barang-error" data-validation-input
                                    data-validation-label="Kode barang"
                                    class="w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 {{ $errors->has('kode_barang') ? 'border-red-500' : 'border-slate-300' }}"
                                >
                                <p id="kode_barang-error" data-validation-error="kode_barang" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $errors->has('kode_barang') ? '' : 'hidden' }}">
                                    @error('kode_barang')
                                        {{ $message }}
                                    @enderror
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">Kode unik identifikasi aset (contoh: 01, 02, BRG-01).</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="nama_barang" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Nama Barang (nama_barang) <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="nama_barang"
                                    id="nama_barang"
                                    value="{{ old('nama_barang') }}"
                                    placeholder="misal: Komputer PC Core i7, Proyektor Epson EB-X400"
                                    maxlength="100" required
                                    aria-describedby="nama_barang-error" data-validation-input
                                    data-validation-label="Nama barang"
                                    class="w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 {{ $errors->has('nama_barang') ? 'border-red-500' : 'border-slate-300' }}"
                                >
                                <p id="nama_barang-error" data-validation-error="nama_barang" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $errors->has('nama_barang') ? '' : 'hidden' }}">
                                    @error('nama_barang')
                                        {{ $message }}
                                    @enderror
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">Nama lengkap atau model perangkat laboratorium.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="stok" class="text-xs font-semibold text-slate-700">
                                        Stok (stok) <span class="text-red-500">*</span>
                                    </label>
                                    <span class="text-[11px] text-slate-400">Satuan: Unit</span>
                                </div>
                                <div data-validation-border class="flex items-center border rounded-lg overflow-hidden {{ $errors->has('stok') ? 'border-red-500' : 'border-slate-300' }}">
                                    <button type="button" id="btnMinus" class="px-3.5 py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold border-r border-slate-300">-</button>
                                    <input
                                        type="number"
                                        name="stok"
                                        id="stok"
                                        value="{{ old('stok', 1) }}"
                                        min="0"
                                        required
                                        aria-describedby="stok-error" data-validation-input
                                        data-validation-label="Stok"
                                        class="w-full py-2 text-center text-sm font-semibold focus:outline-none"
                                    >
                                    <button type="button" id="btnPlus" class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 font-semibold border-l border-slate-300">+</button>
                                </div>
                                <p id="stok-error" data-validation-error="stok" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $errors->has('stok') ? '' : 'hidden' }}">
                                    @error('stok')
                                        {{ $message }}
                                    @enderror
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">Kuantitas unit fisik yang tersedia di lab.</p>
                            </div>
                        </div>

                        <div class="mb-7">
                            <label class="block text-xs font-semibold text-slate-700">
                                Kondisi (kondisi) <span class="text-red-500">*</span>
                            </label>
                            <p class="text-[11px] text-slate-400 mb-3">Pilih status kelayakan operasional unit sesuai data laboratorium.</p>

                            @php $selectedKondisi = old('kondisi', 'baik'); @endphp
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <label class="condition-option cursor-pointer rounded-xl border p-4 transition {{ $selectedKondisi === 'baik' ? 'border-blue-600 bg-blue-50/60' : 'border-slate-200 bg-white' }}">
                                    <input type="radio" name="kondisi" value="baik" class="sr-only" required
                                        data-validation-input data-validation-label="Kondisi"
                                        aria-describedby="kondisi-error"
                                        {{ $selectedKondisi === 'baik' ? 'checked' : '' }}>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 mb-2">Baik / Normal</span>
                                    <p class="text-xs text-slate-600">Perangkat berfungsi 100% prima dan siap dialokasikan ke meja siswa.</p>
                                </label>

                                <label class="condition-option cursor-pointer rounded-xl border p-4 transition {{ $selectedKondisi === 'rusak ringan' ? 'border-blue-600 bg-blue-50/60' : 'border-slate-200 bg-white' }}">
                                    <input type="radio" name="kondisi" value="rusak ringan" class="sr-only" {{ $selectedKondisi === 'rusak ringan' ? 'checked' : '' }}>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 mb-2">Perlu Servis</span>
                                    <p class="text-xs text-slate-600">Fungsi parsial terganggu atau membutuhkan perawatan teknisi.</p>
                                </label>

                                <label class="condition-option cursor-pointer rounded-xl border p-4 transition {{ $selectedKondisi === 'rusak berat' ? 'border-blue-600 bg-blue-50/60' : 'border-slate-200 bg-white' }}">
                                    <input type="radio" name="kondisi" value="rusak berat" class="sr-only" {{ $selectedKondisi === 'rusak berat' ? 'checked' : '' }}>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700 mb-2">Rusak berat</span>
                                    <p class="text-xs text-slate-600">Mati total atau komponen vital cacat, menunggu pengafiran/lelang.</p>
                                </label>
                            </div>
                            <p id="kondisi-error" data-validation-error="kondisi" role="alert"
                                class="mt-1 text-xs text-red-600 {{ $errors->has('kondisi') ? '' : 'hidden' }}">
                                @error('kondisi')
                                    {{ $message }}
                                @enderror
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="{{ route('items.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">
                                <i class="bi bi-arrow-left"></i>
                                <span>Batal / Kembali</span>
                            </a>
                            <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">
                                <i class="bi bi-floppy"></i>
                                <span>Simpan Data</span>
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app-layout.js') }}"></script>
    <script src="{{ asset('js/item-form.js') }}"></script>
</body>
</html>