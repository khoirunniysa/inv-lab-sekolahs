@php
    $flashMessage = session('success') ?? session('status');
    $isDeleteFlash = session('toast_type') === 'danger';
@endphp

@if ($flashMessage)
    <div data-flash-toast role="status" aria-live="polite"
        class="fixed right-3 top-2 z-[100] w-[300px] max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-lg border-l-4 {{ $isDeleteFlash ? 'border-red-600' : 'border-emerald-600' }} bg-white shadow-lg transition-all duration-300 ease-out">
        <div class="flex items-center gap-2.5 px-3 py-2">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $isDeleteFlash ? 'bg-red-600 text-sm' : 'bg-emerald-600 text-base' }} text-white">
                <i class="bi {{ $isDeleteFlash ? 'bi-trash' : 'bi-check-lg' }}"></i>
            </span>
            <div class="min-w-0 flex-1 leading-snug">
                <p class="text-xs font-bold {{ $isDeleteFlash ? 'text-red-700' : 'text-emerald-700' }}">
                    {{ $isDeleteFlash ? 'Dihapus' : 'Success' }}
                </p>
                <p class="break-words text-xs text-slate-600">{{ $flashMessage }}</p>
            </div>
            <button type="button" data-dismiss-toast aria-label="Tutup notifikasi"
                class="text-xs text-slate-400 hover:text-slate-600">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="h-1 {{ $isDeleteFlash ? 'bg-red-100' : 'bg-emerald-100' }}">
            <div class="h-full origin-left {{ $isDeleteFlash ? 'bg-red-500' : 'bg-emerald-400' }}" style="animation: flash-toast-progress 5s linear forwards;"></div>
        </div>
    </div>
    <style>
        @keyframes flash-toast-progress {
            to {
                transform: scaleX(0);
            }
        }
    </style>
    <script src="{{ asset('js/flash-toast.js') }}" defer></script>
@endif