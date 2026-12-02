<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - INVEN PRO</title>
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
                <a href="{{ route('dashboard') }}"
                    class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Dashboard</a>
                <a href="{{ route('users.index') }}"
                    class="block px-3.5 py-2.5 rounded-lg text-sm font-medium bg-blue-600 text-white whitespace-nowrap">Manajemen
                    Pengguna</a>
                <a href="{{ route('items.index') }}"
                    class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Data
                    Barang</a>
                <a href="{{ route('categories.index') }}"
                    class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Kategori
                    Barang</a>
                <a href="{{ route('borrowings.index') }}"
                    class="block px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 whitespace-nowrap">Peminjaman
                    Barang</a>
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            @include('partials.authenticated-header')

            <main class="p-4 sm:p-6 flex-1">
                <h1 class="text-2xl font-bold text-slate-900">Manajemen Pengguna</h1>
                <p class="text-sm text-slate-500 mt-0.5 mb-5">Pengelolaan data pengguna laboratorium komputer.</p>

                <div class="mb-4 flex flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-64">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search"
                            data-search-table="usersTable"
                            class="w-full pl-8 pr-3 py-1.5 text-sm bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                        >
                    </div>
                    <button type="button" data-open-modal="createUserModal"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-1.5 text-sm font-medium text-white transition hover:bg-blue-700">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Pengguna</span>
                    </button>
                    <a href="{{ route('dashboard') }}" aria-label="Kembali"
                        class="ml-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-3 sm:px-3.5 py-1.5 rounded-lg transition shrink-0">
                        <i class="bi bi-arrow-left"></i>
                        <span class="hidden sm:inline">Kembali</span>
                    </a>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table id="usersTable" class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-600 text-white text-xs font-semibold">
                                    <th class="py-3 px-4 whitespace-nowrap">Id</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Nama Pengguna</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Email Pengguna</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Password</th>
                                    <th class="py-3 px-4 whitespace-nowrap">Role</th>
                                    <th class="py-3 px-4 whitespace-nowrap text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse($users as $user)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            {{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $user->name }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $user->email }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-slate-500"
                                            title="Password tersimpan dengan aman">
                                            &bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;
                                        </td>
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            {{ $user->role === 'admin' ? 'Admin' : 'Siswa' }}
                                        </td>
                                        <td class="py-3 px-4 whitespace-nowrap text-center">
                                            <div class="inline-flex items-center gap-3">
                                                <button type="button" data-open-modal="editUser{{ $user->id }}"
                                                    class="text-emerald-600 hover:text-emerald-700" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" data-open-modal="deleteModal"
                                                    data-url="{{ route('users.destroy', $user) }}"
                                                    data-message="Yakin ingin menghapus pengguna {{ $user->name }}? Riwayat peminjamannya juga akan dihapus."
                                                    class="text-red-600 hover:text-red-700" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-search-empty>
                                        <td colspan="6" class="py-8 px-4 text-center text-sm text-slate-400">Belum
                                            ada data pengguna.</td>
                                    </tr>
                                @endforelse
                                <tr data-search-no-results class="hidden">
                                    <td colspan="6" class="py-8 px-4 text-center text-sm text-slate-400">Tidak ada pengguna yang cocok dengan pencarian.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <div>Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data</div>
                        @if ($users->hasPages())
                            <div>{{ $users->onEachSide(1)->links() }}</div>
                        @endif
                    </div>
                </div>

                @php
                    $isCreatingUser = old('_form_action') === 'create-user';
                @endphp
                <div id="createUserModal"
                    class="ip-modal {{ $isCreatingUser && $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
                    role="dialog" aria-modal="true" aria-labelledby="createUserTitle">
                    <form action="{{ route('users.store') }}" method="POST" novalidate data-validate-form
                        class="w-full max-w-md max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-xl">
                        @csrf
                        <input type="hidden" name="_form_action" value="create-user">
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <h2 id="createUserTitle" class="font-bold text-slate-900">Tambah Pengguna</h2>
                            <button type="button" data-close-modal aria-label="Tutup"
                                class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <div class="space-y-4 p-5">
                            @if ($isCreatingUser && $errors->any())
                                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                                    <ul class="list-disc list-inside space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div>
                                <label for="newUserName" class="mb-1 block text-xs font-semibold text-slate-700">Nama
                                    Pengguna</label>
                                <input type="text" name="name" id="newUserName"
                                    value="{{ $isCreatingUser ? old('name') : '' }}"
                                    placeholder="Masukkan Nama Pengguna" maxlength="255" required
                                    aria-describedby="newUserName-error" data-validation-input
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isCreatingUser && $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
                                <p id="newUserName-error" data-validation-error="name" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $isCreatingUser && $errors->has('name') ? '' : 'hidden' }}">
                                    @if ($isCreatingUser)
                                        @error('name')
                                            {{ $message }}
                                        @enderror
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label for="newUserEmail"
                                    class="mb-1 block text-xs font-semibold text-slate-700">Email</label>
                                <input type="email" name="email" id="newUserEmail"
                                    value="{{ $isCreatingUser ? old('email') : '' }}"
                                    placeholder="Masukkan Email" maxlength="255" required
                                    aria-describedby="newUserEmail-error" data-validation-input
                                    class="w-full rounded-lg border px-3.5 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isCreatingUser && $errors->has('email') ? 'border-red-500' : 'border-slate-300' }}">
                                <p id="newUserEmail-error" data-validation-error="email" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $isCreatingUser && $errors->has('email') ? '' : 'hidden' }}">
                                    @if ($isCreatingUser)
                                        @error('email')
                                            {{ $message }}
                                        @enderror
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label for="newUserRole"
                                    class="mb-1 block text-xs font-semibold text-slate-700">Role</label>
                                <select name="role" id="newUserRole" required
                                    aria-describedby="newUserRole-error" data-validation-input
                                    class="w-full rounded-lg border bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isCreatingUser && $errors->has('role') ? 'border-red-500' : 'border-slate-300' }}">
                                    <option value="siswa"
                                        {{ $isCreatingUser && old('role') === 'siswa' ? 'selected' : '' }}>Siswa
                                    </option>
                                    <option value="admin"
                                        {{ $isCreatingUser && old('role') === 'admin' ? 'selected' : '' }}>Admin
                                    </option>
                                </select>
                                <p id="newUserRole-error" data-validation-error="role" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $isCreatingUser && $errors->has('role') ? '' : 'hidden' }}">
                                    @if ($isCreatingUser)
                                        @error('role')
                                            {{ $message }}
                                        @enderror
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label for="createPassword"
                                    class="mb-1 block text-xs font-semibold text-slate-700">Password</label>
                                <div class="relative">
                                    <input type="password" name="password" id="createPassword" minlength="8"
                                        placeholder="Masukkan Password" required autocomplete="new-password"
                                        aria-describedby="createPassword-error" data-validation-input
                                        class="w-full rounded-lg border px-3.5 py-2 pr-10 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isCreatingUser && $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                                    <button type="button" data-toggle-password="createPassword"
                                        aria-label="Lihat password"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <p id="createPassword-error" data-validation-error="password" role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $isCreatingUser && $errors->has('password') ? '' : 'hidden' }}">
                                    @if ($isCreatingUser)
                                        @error('password')
                                            {{ $message }}
                                        @enderror
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label for="createPasswordConfirmation"
                                    class="mb-1 block text-xs font-semibold text-slate-700">Konfirmasi Password</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation"
                                        id="createPasswordConfirmation" minlength="8"
                                        placeholder="Konfirmasi Password" required
                                        autocomplete="new-password"
                                        aria-describedby="createPasswordConfirmation-error" data-validation-input
                                        class="w-full rounded-lg border px-3.5 py-2 pr-10 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isCreatingUser && $errors->has('password_confirmation') ? 'border-red-500' : 'border-slate-300' }}">
                                    <button type="button" data-toggle-password="createPasswordConfirmation"
                                        aria-label="Lihat konfirmasi password"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <p id="createPasswordConfirmation-error" data-validation-error="password_confirmation"
                                    role="alert"
                                    class="mt-1 text-xs text-red-600 {{ $isCreatingUser && $errors->has('password_confirmation') ? '' : 'hidden' }}">
                                    @if ($isCreatingUser)
                                        @error('password_confirmation')
                                            {{ $message }}
                                        @enderror
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-4">
                            <button type="button" data-close-modal
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</button>
                            <button type="submit"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>

                @foreach ($users as $user)
                    @php
                        $isEditingUser = (string) old('_edit_user_id') === (string) $user->id;
                        $savedRole = in_array($user->role, ['admin', 'siswa'], true) ? $user->role : 'siswa';
                        $selectedRole =
                            $isEditingUser && in_array(old('role'), ['admin', 'siswa'], true)
                                ? old('role')
                                : $savedRole;
                    @endphp
                    <div id="editUser{{ $user->id }}"
                        class="ip-modal {{ $isEditingUser && $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4"
                        role="dialog" aria-modal="true" aria-labelledby="editUserTitle{{ $user->id }}">
                        <form action="{{ route('users.update', $user) }}" method="POST" novalidate data-validate-form
                            class="w-full max-w-md max-h-[90vh] overflow-y-auto bg-white rounded-2xl shadow-xl">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_edit_user_id" value="{{ $user->id }}">
                            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                                <h2 id="editUserTitle{{ $user->id }}" class="font-bold text-slate-900">Edit
                                    Pengguna</h2>
                                <button type="button" data-close-modal aria-label="Tutup"
                                    class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                            </div>
                            <div class="p-5 space-y-4">
                                @if ($isEditingUser && $errors->any())
                                    <div
                                        class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                                        <ul class="list-disc list-inside space-y-0.5">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div>
                                    <label for="name{{ $user->id }}"
                                        class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengguna</label>
                                    <input type="text" name="name" id="name{{ $user->id }}"
                                        value="{{ $isEditingUser ? old('name', $user->name) : $user->name }}" placeholder="Masukkan Nama Pengguna" maxlength="255" required
                                        aria-describedby="name-error-{{ $user->id }}" data-validation-input
                                        class="w-full px-3.5 py-2 text-sm border rounded-lg placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isEditingUser && $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
                                    <p id="name-error-{{ $user->id }}" data-validation-error="name" role="alert"
                                        class="mt-1 text-xs text-red-600 {{ $isEditingUser && $errors->has('name') ? '' : 'hidden' }}">
                                        @if ($isEditingUser)
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <label for="email{{ $user->id }}"
                                        class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                                    <input type="email" name="email" id="email{{ $user->id }}"
                                        value="{{ $isEditingUser ? old('email', $user->email) : $user->email }}" placeholder="Masukkan Email" maxlength="255" required
                                        aria-describedby="email-error-{{ $user->id }}" data-validation-input
                                        class="w-full px-3.5 py-2 text-sm border rounded-lg placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isEditingUser && $errors->has('email') ? 'border-red-500' : 'border-slate-300' }}">
                                    <p id="email-error-{{ $user->id }}" data-validation-error="email" role="alert"
                                        class="mt-1 text-xs text-red-600 {{ $isEditingUser && $errors->has('email') ? '' : 'hidden' }}">
                                        @if ($isEditingUser)
                                            @error('email')
                                                {{ $message }}
                                            @enderror
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <label for="role{{ $user->id }}"
                                        class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
                                    <select name="role" id="role{{ $user->id }}" required
                                        aria-describedby="role-error-{{ $user->id }}" data-validation-input
                                        class="w-full px-3.5 py-2 text-sm bg-white border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isEditingUser && $errors->has('role') ? 'border-red-500' : 'border-slate-300' }}">
                                        @foreach (['admin', 'siswa'] as $role)
                                            <option value="{{ $role }}"
                                                {{ $selectedRole === $role ? 'selected' : '' }}>
                                                {{ ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p id="role-error-{{ $user->id }}" data-validation-error="role" role="alert"
                                        class="mt-1 text-xs text-red-600 {{ $isEditingUser && $errors->has('role') ? '' : 'hidden' }}">
                                        @if ($isEditingUser)
                                            @error('role')
                                                {{ $message }}
                                            @enderror
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <label for="password{{ $user->id }}"
                                        class="block text-xs font-semibold text-slate-700 mb-1">Password Baru
                                        (opsional)</label>
                                    <div class="relative">
                                        <input type="password" name="password" id="password{{ $user->id }}" placeholder="Masukkan Password Baru"
                                            minlength="8" autocomplete="new-password"
                                            aria-describedby="password-error-{{ $user->id }}" data-validation-input
                                            class="w-full px-3.5 py-2 pr-10 text-sm border rounded-lg placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isEditingUser && $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                                        <button type="button" data-toggle-password="password{{ $user->id }}"
                                            aria-label="Lihat password baru"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <p id="password-error-{{ $user->id }}" data-validation-error="password" role="alert"
                                        class="mt-1 text-xs text-red-600 {{ $isEditingUser && $errors->has('password') ? '' : 'hidden' }}">
                                        @if ($isEditingUser)
                                            @error('password')
                                                {{ $message }}
                                            @enderror
                                        @endif
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">Password lama tidak dapat ditampilkan.
                                        Kosongkan jika tidak ingin menggantinya.</p>
                                </div>
                                <div>
                                    <label for="passwordConfirmation{{ $user->id }}"
                                        class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password
                                        Baru</label>
                                    <div class="relative">
                                        <input type="password" name="password_confirmation"
                                            id="passwordConfirmation{{ $user->id }}" placeholder="Konfirmasi Password Baru" minlength="8"
                                            autocomplete="new-password"
                                            aria-describedby="password-confirmation-error-{{ $user->id }}" data-validation-input
                                            class="w-full px-3.5 py-2 pr-10 text-sm border rounded-lg placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 {{ $isEditingUser && $errors->has('password_confirmation') ? 'border-red-500' : 'border-slate-300' }}">
                                        <button type="button"
                                            data-toggle-password="passwordConfirmation{{ $user->id }}"
                                            aria-label="Lihat konfirmasi password"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <p id="password-confirmation-error-{{ $user->id }}"
                                        data-validation-error="password_confirmation" role="alert"
                                        class="mt-1 text-xs text-red-600 {{ $isEditingUser && $errors->has('password_confirmation') ? '' : 'hidden' }}">
                                        @if ($isEditingUser)
                                            @error('password_confirmation')
                                                {{ $message }}
                                            @enderror
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="px-5 py-4 border-t border-slate-100 flex justify-end gap-2">
                                <button type="button" data-close-modal
                                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</button>
                                <button type="submit"
                                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app-layout.js') }}"></script>
    @include('items.delete-modal.delete-modal')
    @include('items.script.delete-modal-script')
    <script src="{{ asset('js/auth-password.js') }}"></script>
</body>

</html>
