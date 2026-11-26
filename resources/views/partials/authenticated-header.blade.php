<header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
    <button type="button" id="sidebarToggle" aria-label="Toggle Menu" class="lg:hidden text-slate-700 text-xl p-1">
        <i class="bi bi-list"></i>
    </button>
    <button type="button" id="desktopSidebarBtn" aria-label="Toggle Sidebar" class="hidden lg:inline-flex text-slate-700 text-xl p-1 hover:text-blue-600">
        <i class="bi bi-list"></i>
    </button>

    <div class="flex items-center gap-3 ml-auto">
        <div class="flex items-center gap-2">
            <i class="bi bi-person-circle text-2xl text-slate-400"></i>
            <div class="leading-tight">
                <div class="max-w-40 truncate text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-slate-500">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Siswa' }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" title="Keluar" aria-label="Keluar" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-red-200 text-red-500 hover:bg-red-50 transition">
                <i class="bi bi-box-arrow-right text-lg"></i>
            </button>
        </form>
    </div>
</header>
