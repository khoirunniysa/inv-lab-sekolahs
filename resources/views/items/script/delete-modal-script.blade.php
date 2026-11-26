<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('deleteModal');
        const deleteForm = document.getElementById('deleteForm');
        const deleteMessage = document.getElementById('deleteModalMessage');
        if (!deleteModal || !deleteForm) return;

        const openButtons = document.querySelectorAll('[data-open-modal="deleteModal"][data-url]');

        function closeModal() {
            deleteModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            deleteForm.action = '';
        }

        openButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                deleteForm.action = this.dataset.url;
                if (deleteMessage) {
                    deleteMessage.textContent = this.dataset.message || 'Apakah kamu yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
                }
            });
        });

        document.getElementById('closeDeleteModalBtn')?.addEventListener('click', closeModal);
        document.getElementById('cancelDeleteModalBtn')?.addEventListener('click', closeModal);
    });
</script>