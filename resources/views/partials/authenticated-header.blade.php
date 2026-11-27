<header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
    <button type="button" id="sidebarToggle" aria-label="Toggle Menu" class="lg:hidden text-slate-700 text-xl p-1">
        <i class="bi bi-list"></i>
    </button>
    <button type="button" id="desktopSidebarBtn" aria-label="Toggle Sidebar" class="hidden lg:inline-flex text-slate-700 text-xl p-1 hover:text-blue-600">
        <i class="bi bi-list"></i>
    </button>

    <div class="flex items-center gap-3 ml-auto">
        <button type="button" data-open-modal="profilePhotoModal" title="Ubah foto profil"
            class="flex items-center gap-2 rounded-lg p-1 text-left hover:bg-slate-50"
            aria-label="Ubah foto profil">
            @if(auth()->user()->profile_photo_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(auth()->user()->profile_photo_path) }}"
                    alt="Foto profil {{ auth()->user()->name }}" class="h-10 w-10 rounded-full object-cover">
            @else
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-400">
                    <i class="bi bi-person-circle"></i>
                </span>
            @endif
            <span class="leading-tight">
                <span class="block max-w-40 truncate text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                <span class="block text-[11px] text-slate-500">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Siswa' }}</span>
            </span>
        </button>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" title="Keluar" aria-label="Keluar" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-red-200 text-red-500 hover:bg-red-50 transition">
                <i class="bi bi-box-arrow-right text-lg"></i>
            </button>
        </form>
    </div>
    @include('partials.flash-toast')
</header>

<div id="profilePhotoModal"
    class="ip-modal {{ $errors->profilePhoto->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
    role="dialog" aria-modal="true" aria-labelledby="profilePhotoTitle">
    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data"
        novalidate data-validate-form
        class="w-full max-w-md rounded-2xl bg-white shadow-xl">
        @csrf
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 id="profilePhotoTitle" class="font-bold text-slate-900">Ganti Foto Profil</h2>
            <button type="button" data-close-modal aria-label="Tutup"
                class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="space-y-4 p-5">
            <label for="profilePhoto" class="block text-sm font-medium text-slate-700">Pilih foto (maksimal 2 MB)</label>
            <input type="file" name="profile_photo" id="profilePhoto" accept="image/*" required
                aria-describedby="profilePhoto-error" data-validation-input
                data-validation-label="Foto profil"
                data-validation-required-message="Pilih foto profil terlebih dahulu."
                data-validation-file="image" data-max-file-size="2097152"
                data-max-file-message="Ukuran foto profil maksimal 2 MB."
                class="w-full rounded-lg border px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:font-medium file:text-blue-700 {{ $errors->profilePhoto->has('profile_photo') ? 'border-red-500' : 'border-slate-300' }}">
            <p id="profilePhoto-error" data-validation-error="profile_photo" role="alert"
                class="mt-1 text-xs text-red-600 {{ $errors->profilePhoto->has('profile_photo') ? '' : 'hidden' }}">{{ $errors->profilePhoto->first('profile_photo') }}</p>
        </div>
        <div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-4">
            <button type="button" data-close-modal
                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</button>
            <button type="submit"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan Foto</button>
        </div>
    </form>
</div>
<script src="{{ asset('js/form-validation.js') }}"></script>
