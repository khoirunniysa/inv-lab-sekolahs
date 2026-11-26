document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('ipSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const mobileToggle = document.getElementById('sidebarToggle');
    const desktopToggle = document.getElementById('desktopSidebarBtn');

    function toggleMobileSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        sidebar.classList.toggle('lg:w-60');
        sidebar.classList.toggle('lg:w-0');
        sidebar.classList.toggle('lg:overflow-hidden');
        sidebar.classList.toggle('lg:border-r-0');
    }

    mobileToggle?.addEventListener('click', toggleMobileSidebar);
    backdrop?.addEventListener('click', toggleMobileSidebar);
    desktopToggle?.addEventListener('click', toggleDesktopSidebar);

    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('#itemsTable tbody tr').forEach((row) => {
                if (!row.querySelector('td')) return;
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    const categorySearch = document.getElementById('categorySearch');
    if (categorySearch) {
        categorySearch.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('#categoryGrid > .category-card-item').forEach((card) => {
                card.style.display = card.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', function () {
            const modal = document.getElementById(this.dataset.openModal);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', function () {
            const modal = this.closest('.ip-modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    document.querySelectorAll('.ip-modal').forEach((modal) => {
        modal.addEventListener('click', function (event) {
            if (event.target === this) {
                this.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        document.querySelectorAll('.ip-modal:not(.hidden)').forEach((modal) => {
            modal.classList.add('hidden');
        });
        document.body.classList.remove('overflow-hidden');
    });
});
