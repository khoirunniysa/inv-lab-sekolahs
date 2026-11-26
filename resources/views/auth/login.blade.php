<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - INVEN PRO</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><rect x='3' y='4' width='18' height='12' rx='2'/><rect x='8' y='18' width='8' height='2' rx='1'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body
    class="min-h-screen flex items-center justify-center p-4 text-slate-800 antialiased bg-cover bg-center bg-no-repeat"
    style="background-image: url('{{ asset('images/auth-page-bg.jpeg') }}');"
>
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between">
            <div>
                <div class="lg:hidden flex items-center gap-2.5 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                        <i class="bi bi-archive text-lg"></i>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-blue-600 leading-tight">INVEN PRO</div>
                        <div class="text-[10px] text-slate-500 leading-tight">INVENTARIS LAB KOMPUTER</div>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-slate-900">Masuk ke Akun Anda</h1>
                <p class="hidden lg:block text-sm text-slate-500 mt-1 mb-6">Masukkan email dan kata sandi untuk mengakses.</p>

                @if(session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif
                <form action="{{ route('login') }}" method="POST" autocomplete="off" novalidate class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau ID Karyawan</label>
                        <div class="relative">
                            <i class="bi bi-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="Masukkan email"
                                autocomplete="off"
                                data-no-autofill
                                readonly
                                aria-describedby="email-error"
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }} focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                            >
                        </div>
                        @error('email')
                            <p id="email-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <i class="bi bi-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan Kata Sandi"
                                autocomplete="new-password"
                                data-no-autofill
                                readonly
                                aria-describedby="password-error"
                                class="w-full pl-10 pr-10 py-2.5 text-sm rounded-lg border {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }} focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                            >
                            <button
                                type="button"
                                data-toggle-password="password"
                                aria-label="Lihat kata sandi"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline font-medium">Lupa kata sandi?</a>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5 px-4 rounded-lg transition inline-flex items-center justify-center gap-2"
                    >
                        <span>Masuk</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

            </div>

            <div class="hidden lg:block text-center text-[11px] text-slate-400 mt-8 pt-3">
                Kebijakan Privasi • Syarat Layanan • Bantuan
            </div>
        </div>

        <div class="hidden lg:block lg:col-span-5 relative min-h-[280px] lg:min-h-full bg-slate-900 overflow-hidden">
            <img
                src="{{ asset('images/auth-lab-bg.jpg') }}"
                alt="Ilustrasi Inventaris Lab Komputer"
                class="absolute inset-0 w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/25"></div>

            <div class="relative z-10 h-full p-6 sm:p-8 flex flex-col justify-between text-white">
                <div class="inline-flex items-center gap-2.5 bg-slate-950/75 backdrop-blur-sm border border-white/15 rounded-xl px-3.5 py-2 w-fit">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                        <i class="bi bi-archive text-white text-sm"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold leading-tight flex items-center gap-1.5">
                            <span>InvenPro</span>
                            <span class="px-1.5 py-0.5 text-[9px] bg-slate-700 rounded uppercase">Enterprise</span>
                        </div>
                        <div class="text-[10px] text-slate-300 leading-tight">Inventaris Lab Komputer</div>
                    </div>
                </div>

                <div>
                    <h2 class="text-lg font-bold leading-snug mb-2">Konektivitas Cerdas &amp; Presisi Logistik Real-Time</h2>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Solusi inventaris terintegrasi untuk pusat distribusi modern, konstruksi, dan enterprise.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/auth-password.js') }}"></script>
</body>
</html>