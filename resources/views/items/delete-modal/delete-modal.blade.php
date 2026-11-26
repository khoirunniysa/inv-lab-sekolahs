<!-- Modal Konfirmasi Hapus (Versi Tailwind) -->
<div id="deleteModal" class="ip-modal hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-xl border border-gray-200">
        <div class="px-5 py-4">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
            <h3 id="deleteModalTitle" class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
            <button type="button" id="closeDeleteModalBtn" data-close-modal class="text-gray-400 hover:text-gray-700 text-xl leading-none" aria-label="Tutup">
                ×
            </button>
        </div>

        <p id="deleteModalMessage" class="mt-4 text-sm text-gray-600">
            Apakah kamu yakin ingin menghapus data barang ini? Tindakan ini tidak dapat dibatalkan.
        </p>

        <form id="deleteForm" method="POST" action="" class="mt-6 flex justify-end gap-2">
            @csrf
            @method('DELETE')
            <button type="button" id="cancelDeleteModalBtn" data-close-modal class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                Batal
            </button>
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition">
                Ya, Hapus
            </button>
        </form>
        </div>
    </div>
</div>