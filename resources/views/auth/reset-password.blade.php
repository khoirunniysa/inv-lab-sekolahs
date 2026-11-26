<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi - INVEN PRO</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><rect x='3' y='4' width='18' height='12' rx='2'/><rect x='8' y='18' width='8' height='2' rx='1'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100 p-4 text-slate-800"
    style="background-image: url('{{ asset('images/auth-page-bg.jpeg') }}');"
    >
    <main class="w-full max-w-md rounded-2xl bg-white p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-slate-900">Atur Ulang Kata Sandi</h1>
        <p class="mt-2 mb-6 text-sm text-slate-500">Buat kata sandi baru untuk akun Anda.</p>

        @if($errors->has('token'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first('token') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" autocomplete="off" novalidate class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="mb-1 block text-xs font-semibold text-slate-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', request('email')) }}" autocomplete="off" aria-describedby="email-error"
                    class="w-full rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                @error('email')
                    <p id="email-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="resetPassword" class="mb-1 block text-xs font-semibold text-slate-700">Password Baru</label>
                <div class="relative">
                    <input type="password" name="password" id="resetPassword" minlength="8" autocomplete="off" aria-describedby="password-error"
                        class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }} px-3.5 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <button type="button" data-toggle-password="resetPassword" aria-label="Lihat password baru"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="resetPasswordConfirmation" class="mb-1 block text-xs font-semibold text-slate-700">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="resetPasswordConfirmation" minlength="8" autocomplete="off" aria-describedby="password-confirmation-error"
                        class="w-full rounded-lg border {{ $errors->has('password_confirmation') ? 'border-red-500' : 'border-slate-300' }} px-3.5 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <button type="button" data-toggle-password="resetPasswordConfirmation" aria-label="Lihat konfirmasi password"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <p id="password-confirmation-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Simpan Password Baru
            </button>
        </form>
    </main>
    <script src="{{ asset('js/auth-password.js') }}"></script>
</body>
</html>
