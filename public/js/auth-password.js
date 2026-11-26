document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-no-autofill]').forEach((input) => {
        input.addEventListener('focus', function () {
            this.removeAttribute('readonly');
        }, { once: true });
    });

    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', function () {
            const targetId = this.dataset.togglePassword;
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const icon = this.querySelector('i');
            if (icon) {
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            }
        });
    });
});
