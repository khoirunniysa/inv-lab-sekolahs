document.addEventListener('DOMContentLoaded', function () {
    const toast = document.querySelector('[data-flash-toast]');
    if (!toast) return;

    let dismissTimeout = window.setTimeout(dismissToast, 5000);

    function dismissToast() {
        window.clearTimeout(dismissTimeout);
        toast.classList.add('translate-y-2', 'opacity-0');
        window.setTimeout(() => toast.remove(), 300);
    }

    toast.querySelector('[data-dismiss-toast]')?.addEventListener('click', dismissToast);
});
