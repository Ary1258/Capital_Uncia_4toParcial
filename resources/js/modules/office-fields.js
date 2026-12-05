/**
 * Repetidor accesible de oficinas por empresa.
 *
 * Agrega y quita filas sin JavaScript inline y mantiene los índices del
 * arreglo `oficinas[...]` consecutivos para que Laravel los valide.
 */
export function initOfficeFields() {
    document.querySelectorAll('[data-office-fields]').forEach((fieldset) => {
        const list = fieldset.querySelector('[data-office-list]');
        const template = fieldset.querySelector('[data-office-template]');
        const addButton = fieldset.querySelector('[data-add-office]');

        if (!list || !template || !addButton) {
            return;
        }

        let nextIndex = list.querySelectorAll('[data-office-row]').length;

        const rows = () => Array.from(list.querySelectorAll('[data-office-row]'));

        const refreshRemoveButtons = () => {
            const total = rows().length;

            rows().forEach((row) => {
                const button = row.querySelector('[data-remove-office]');

                if (button) {
                    button.hidden = total === 1;
                }
            });
        };

        const reindex = () => {
            rows().forEach((row, index) => {
                row.querySelectorAll('input').forEach((input) => {
                    input.name = input.name.replace(/oficinas\[\d+\]/, `oficinas[${index}]`);
                });
            });
        };

        addButton.addEventListener('click', () => {
            list.insertAdjacentHTML(
                'beforeend',
                template.innerHTML.replaceAll('__INDEX__', String(nextIndex))
            );

            nextIndex += 1;

            const row = list.lastElementChild;
            row?.querySelector('input')?.focus();
            refreshRemoveButtons();
        });

        fieldset.addEventListener('click', (event) => {
            const removeButton = event.target.closest('[data-remove-office]');

            if (!removeButton || rows().length === 1) {
                return;
            }

            removeButton.closest('[data-office-row]')?.remove();
            nextIndex = rows().length;
            reindex();
            refreshRemoveButtons();
            addButton.focus();
        });

        refreshRemoveButtons();
    });
}
