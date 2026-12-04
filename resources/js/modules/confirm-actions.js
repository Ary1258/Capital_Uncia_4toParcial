/**
 * Confirmación accesible para formularios destructivos.
 *
 * Sustituye los atributos onsubmit="return confirm(...)" por data-confirm,
 * de modo que no haya JavaScript inline y funcione con delegación de eventos.
 */
export function initConfirmActions() {
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-confirm]');

        if (!form) {
            return;
        }

        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
}
