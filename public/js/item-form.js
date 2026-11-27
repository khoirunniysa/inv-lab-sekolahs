document.addEventListener('DOMContentLoaded', function () {
    const stokInput = document.getElementById('stok');
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');
    const btnAutoCode = document.getElementById('btnAutoCode');
    const kodeInput = document.getElementById('kode_barang');
    const conditionCards = document.querySelectorAll('.condition-option');

    btnMinus?.addEventListener('click', function () {
        if (!stokInput) return;
        const val = parseInt(stokInput.value, 10) || 0;
        stokInput.value = Math.max(0, val - 1);
        stokInput.dispatchEvent(new Event('input', { bubbles: true }));
    });

    btnPlus?.addEventListener('click', function () {
        if (!stokInput) return;
        const val = parseInt(stokInput.value, 10) || 0;
        stokInput.value = val + 1;
        stokInput.dispatchEvent(new Event('input', { bubbles: true }));
    });

    btnAutoCode?.addEventListener('click', function () {
        if (!kodeInput) return;
        const randomNum = Math.floor(10 + Math.random() * 89);
        kodeInput.value = `BRG-${randomNum}`;
        kodeInput.dispatchEvent(new Event('input', { bubbles: true }));
    });

    conditionCards.forEach((card) => {
        card.addEventListener('click', function () {
            conditionCards.forEach((item) => {
                item.classList.remove('border-blue-600', 'bg-blue-50/60');
                item.classList.add('border-slate-200', 'bg-white');
            });

            this.classList.remove('border-slate-200', 'bg-white');
            this.classList.add('border-blue-600', 'bg-blue-50/60');

            const radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });
});
