/**
 * Validación progresiva de formularios con la API nativa del navegador
 * (checkValidity / reportValidity). No reemplaza la validación del servidor:
 * solo da feedback inmediato antes de enviar.
 */
export function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');

    forms.forEach((form) => {
        const message = document.createElement('p');
        message.className = 'mt-1 text-sm font-medium text-rose-600 sm:col-span-2';
        message.setAttribute('role', 'alert');
        message.hidden = true;
        form.appendChild(message);

        const fields = () =>
            Array.from(form.elements).filter(
                (element) => element instanceof HTMLElement && element.willValidate
            );

        const refresh = () => {
            const invalid = fields().filter((field) => !field.checkValidity());

            fields().forEach((field) => {
                if (field.checkValidity()) {
                    field.removeAttribute('aria-invalid');
                } else {
                    field.setAttribute('aria-invalid', 'true');
                }
            });

            if (invalid.length > 0) {
                message.hidden = false;
                message.textContent = `Revisa ${invalid.length} campo(s): ${invalid
                    .map((field) => field.labels?.[0]?.textContent?.trim() || field.name)
                    .slice(0, 3)
                    .join(', ')}.`;
            } else {
                message.hidden = true;
                message.textContent = '';
            }

            return invalid;
        };

        form.addEventListener('submit', (event) => {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            const invalid = refresh();

            if (invalid.length > 0) {
                event.preventDefault();
                invalid[0].focus();
                invalid[0].reportValidity();
                return;
            }

            form.dataset.submitting = 'true';
            form.setAttribute('aria-busy', 'true');

            const button = form.querySelector('button[type="submit"], input[type="submit"]');

            if (button) {
                button.dataset.busy = 'true';
            }
        });

        form.addEventListener('input', refresh);
        form.addEventListener('change', refresh);
    });
}
