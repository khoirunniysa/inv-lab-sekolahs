document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-validate-form]').forEach((form) => {
        const fields = Array.from(form.querySelectorAll('[data-validation-input]'));
        let hasSubmitted = false;

        const getMessage = (field) => {
            const label = form.querySelector(`label[for="${field.id}"]`);
            const labelText = field.dataset.validationLabel
                || label?.textContent.trim().replace(/\s+/g, ' ').replace(/\s*\*$/, '')
                || 'Kolom ini';

            if (field.type === 'file' && field.files?.length) {
                const file = field.files[0];
                const maxFileSize = Number(field.dataset.maxFileSize);

                if (field.dataset.validationFile === 'image' && file.type && !file.type.startsWith('image/')) {
                    return 'Foto profil harus berupa gambar.';
                }

                if (maxFileSize && file.size > maxFileSize) {
                    return field.dataset.maxFileMessage || 'Ukuran file terlalu besar.';
                }
            }

            if (field.name === 'password_confirmation') {
                const password = form.querySelector('[name="password"]');

                if (password?.value && !field.value) {
                    return 'Konfirmasi password wajib diisi.';
                }

                if (field.value && field.value !== password?.value) {
                    return 'Konfirmasi password tidak cocok.';
                }
            }

            if (field.validity.valueMissing) {
                return field.dataset.validationRequiredMessage || `${labelText} wajib diisi.`;
            }

            if (field.validity.typeMismatch && field.type === 'email') {
                return 'Format email tidak valid.';
            }

            if (field.validity.tooShort) {
                return `${labelText} minimal ${field.minLength} karakter.`;
            }

            if (field.validity.tooLong) {
                return `${labelText} maksimal ${field.maxLength} karakter.`;
            }

            if (field.validity.rangeUnderflow) {
                return `${labelText} tidak boleh kurang dari ${field.min}.`;
            }

            if (field.validity.rangeOverflow) {
                return `${labelText} tidak boleh lebih dari ${field.max}.`;
            }

            return '';
        };

        const getErrorElement = (field) => Array.from(form.querySelectorAll('[data-validation-error]'))
            .find((element) => element.dataset.validationError === field.name);

        const updateField = (field) => {
            const errorElement = getErrorElement(field);
            const message = getMessage(field);

            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.toggle('hidden', !message);
            }

            const borderElement = field.closest('[data-validation-border]') || field;
            borderElement.classList.toggle('border-red-500', Boolean(message));
            borderElement.classList.toggle('border-slate-300', !message);
            field.setAttribute('aria-invalid', message ? 'true' : 'false');

            return message;
        };

        fields.forEach((field) => {
            const validateFieldIfNeeded = () => {
                if (hasSubmitted || !getErrorElement(field)?.classList.contains('hidden')) {
                    updateField(field);
                }

                if (field.name === 'password') {
                    const confirmation = form.querySelector('[name="password_confirmation"]');
                    if (confirmation && (
                        hasSubmitted || !getErrorElement(confirmation)?.classList.contains('hidden')
                    )) {
                        updateField(confirmation);
                    }
                }
            };

            field.addEventListener('input', validateFieldIfNeeded);
            field.addEventListener('change', validateFieldIfNeeded);
        });

        form.addEventListener('submit', (event) => {
            hasSubmitted = true;
            let firstInvalidField = null;

            fields.forEach((field) => {
                if (updateField(field) && !firstInvalidField) {
                    firstInvalidField = field;
                }
            });

            if (firstInvalidField) {
                event.preventDefault();
                firstInvalidField.focus();
            }
        });
    });
});
