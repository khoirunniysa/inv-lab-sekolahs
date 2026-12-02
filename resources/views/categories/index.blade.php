<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Barang - INVEN PRO</title>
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
                <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Dashboard</a>
                <a href="{{ route('users.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Manajemen Pengguna</a>
                <a href="{{ route('items.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Data Barang</a>
                <a href="{{ route('categories.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Kategori Barang</a>
                <a href="{{ route('borrowings.index') }}" class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Peminjaman Barang</a>
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.authenticated-header')

            <main class="p-4 sm:p-6 flex-1">
                <h1 class="text-2xl font-bold text-slate-900">Kategori Barang</h1>
                <p class="text-sm text-slate-500 mt-0.5 mb-5">Klasifikasi dan pengelompokan barang laboratorium komputer.</p>

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <div class="relative w-full sm:w-64">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input
                            type="text"
                            id="categorySearch"
                            placeholder="Search"
                            class="w-full pl-8 pr-3 py-1.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                        >
                    </div>

                    <button type="button" data-open-modal="categoryModal" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3.5 py-1.5 rounded-lg transition">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data</span>
                    </button>
                    <a href="{{ route('dashboard') }}" aria-label="Kembali"
                        class="ml-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 sm:px-3.5 py-1.5 rounded-lg transition shrink-0">
                        <i class="bi bi-arrow-left"></i>
                        <span class="hidden sm:inline">Kembali</span>
                    </a>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 mb-5 text-xs font-bold text-slate-600 uppercase">
                    JUMLAH KATEGORI : {{ $categories->total() }}
                </div>

                <div id="categoryGrid" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @forelse($categories as $category)
                        <div class="category-card-item bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="text-xs font-semibold text-slate-700 pb-2.5 mb-3 border-b border-slate-100">Keterangan</div>
                                <div class="text-[11px] text-slate-400">
                                    Kategori ID : {{ str_pad($category->id, 4, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-sm text-slate-800 mt-0.5 mb-4">
                                    Kategori Barang : <strong>{{ $category->name }}</strong>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" data-open-modal="editCategory{{ $category->id }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium py-1.5 px-3 rounded-lg">
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    data-open-modal="deleteModal"
                                    data-url="{{ route('categories.destroy', $category) }}"
                                    data-message="Yakin ingin menghapus kategori ini?"
                                    class="flex-1 border border-blue-600 text-blue-600 hover:bg-blue-50 text-xs font-medium py-1.5 px-3 rounded-lg"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>

                        @php
                            $isEditingCategory = (string) old('_edit_category_id') === (string) $category->id;
                        @endphp
                        <div id="editCategory{{ $category->id }}" class="ip-modal {{ $isEditingCategory && $errors->has('name') ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
                            <form action="{{ route('categories.update', $category) }}" method="POST" novalidate data-validate-form class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="_edit_category_id" value="{{ $category->id }}">
                                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                                    <h5 class="font-bold text-slate-900 text-sm">Edit Kategori</h5>
                                    <button type="button" data-close-modal class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                                </div>
                                <div class="p-5">
                                    <label for="editCategoryName{{ $category->id }}" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama kategori</label>
                                    <input type="text" name="name" id="editCategoryName{{ $category->id }}"
                                        value="{{ $isEditingCategory ? old('name', $category->name) : $category->name }}"
                                        maxlength="100" required aria-describedby="editCategoryNameError{{ $category->id }}"
                                        data-validation-input
                                        class="w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isEditingCategory && $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
                                    <p id="editCategoryNameError{{ $category->id }}" data-validation-error="name" role="alert"
                                        class="mt-1 text-xs text-red-600 {{ $isEditingCategory && $errors->has('name') ? '' : 'hidden' }}">
                                        @if ($isEditingCategory)
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        @endif
                                    </p>
                                </div>
                                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                                    <button type="button" data-close-modal class="px-3.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg">Batal</button>
                                    <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">Simpan</button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <div class="col-span-full bg-white border border-slate-200 rounded-xl p-6 text-center text-sm text-slate-400">
                            Belum ada kategori barang.
                        </div>
                    @endforelse
                </div>
                @if ($categories->hasPages())
                    <div class="mt-4 flex justify-end">{{ $categories->onEachSide(1)->links() }}</div>
                @endif
            </main>
        </div>
    </div>

    @php
        $isCreatingCategory = old('_form_action') === 'create-category';
    @endphp
    <div id="categoryModal" class="ip-modal {{ $isCreatingCategory && $errors->has('name') ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <form action="{{ route('categories.store') }}" method="POST" novalidate data-validate-form class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
            @csrf
            <input type="hidden" name="_form_action" value="create-category">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h5 class="font-bold text-slate-900 text-sm">Tambah Kategori</h5>
                <button type="button" data-close-modal class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="p-5">
                <label for="categoryName" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama kategori</label>
                <input type="text" name="name" id="categoryName"
                    value="{{ $isCreatingCategory ? old('name') : '' }}" placeholder="Contoh: Hardware"
                    maxlength="100" required aria-describedby="categoryNameError" data-validation-input
                    class="w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isCreatingCategory && $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
                <p id="categoryNameError" data-validation-error="name" role="alert"
                    class="mt-1 text-xs text-red-600 {{ $isCreatingCategory && $errors->has('name') ? '' : 'hidden' }}">
                    @if ($isCreatingCategory)
                        @error('name')
                            {{ $message }}
                        @enderror
                    @endif
                </p>
            </div>
            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-close-modal class="px-3.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/app-layout.js') }}"></script>
    @include('items.delete-modal.delete-modal')
    @include('items.script.delete-modal-script')
</body>
</html>