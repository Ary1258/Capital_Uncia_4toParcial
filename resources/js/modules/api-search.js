import { getJson } from '../lib/http';

/**
 * Consulta en vivo de pasajeros contra GET /api/v1/pasajeros?q=...
 *
 * La tabla se construye con textContent (nunca innerHTML con datos de la API)
 * y se cancela la petición anterior si el usuario sigue escribiendo.
 */
export function initApiSearch() {
    const form = document.querySelector('[data-api-search]');

    if (!form) {
        return;
    }

    const endpoint = form.dataset.endpoint;
    const editUrlTemplate = form.dataset.editUrl ?? '';
    const input = form.querySelector('input[name="q"]');
    const submit = form.querySelector('button[type="submit"]');
    const feedback = document.getElementById('api-feedback');
    const results = document.getElementById('api-results');
    const meta = document.getElementById('api-meta');

    if (!endpoint || !input || !feedback || !results || !meta) {
        return;
    }

    let controller = null;
    let debounce = null;

    const setFeedback = (message, state = 'info') => {
        feedback.textContent = message;
        feedback.dataset.state = state;
    };

    const clearResults = () => {
        results.replaceChildren();
        meta.textContent = '';
    };

    const cell = (row, value) => {
        const td = document.createElement('td');
        td.className = 'px-3 py-2 align-top text-slate-600';
        td.textContent = value ?? '—';
        row.appendChild(td);
    };

    const render = (payload, query) => {
        clearResults();

        const rows = Array.isArray(payload?.data) ? payload.data : [];
        const total = payload?.meta?.total ?? rows.length;

        if (rows.length === 0) {
            setFeedback(
                query === ''
                    ? 'No hay pasajeros registrados todavía.'
                    : `No se encontraron pasajeros para “${query}”.`,
                'info'
            );
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm';

        const table = document.createElement('table');
        table.className = 'min-w-full divide-y divide-slate-200 text-sm';

        const caption = document.createElement('caption');
        caption.className = 'sr-only';
        caption.textContent = 'Resultados de la búsqueda de pasajeros obtenidos desde la API v1';
        table.appendChild(caption);

        const thead = document.createElement('thead');
        thead.className = 'bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
        const headRow = document.createElement('tr');
        ['CI', 'Nombres', 'Apellidos', 'Edad', 'Teléfono', 'Procedencia', ''].forEach((label) => {
            const th = document.createElement('th');
            th.scope = 'col';
            th.className = 'px-3 py-2';
            th.textContent = label;
            headRow.appendChild(th);
        });
        thead.appendChild(headRow);
        table.appendChild(thead);

        const tbody = document.createElement('tbody');
        tbody.className = 'divide-y divide-slate-100';

        rows.forEach((pasajero) => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-slate-50';

            cell(row, pasajero.ci_pasajero);
            cell(row, pasajero.nombres);
            cell(row, pasajero.apellidos);
            cell(row, pasajero.edad);
            cell(row, pasajero.telefono);
            cell(row, pasajero.procedencia);

            const actions = document.createElement('td');
            actions.className = 'px-3 py-2 text-right';

            if (editUrlTemplate !== '') {
                const link = document.createElement('a');
                link.href = editUrlTemplate.replace('__CI__', encodeURIComponent(pasajero.ci_pasajero));
                link.className = 'font-medium text-indigo-600 hover:text-indigo-800';
                link.textContent = 'Editar';
                actions.appendChild(link);
            }

            row.appendChild(actions);
            tbody.appendChild(row);
        });

        table.appendChild(tbody);
        wrapper.appendChild(table);
        results.appendChild(wrapper);

        setFeedback(`Mostrando ${rows.length} de ${total} pasajero(s).`, 'ok');
        meta.textContent = `GET /api/v1/pasajeros?q=${encodeURIComponent(query)}&per_page=10 · ${total} coincidencia(s)`;
    };

    const search = async () => {
        controller?.abort();
        controller = new AbortController();

        const query = input.value.trim();
        submit?.setAttribute('aria-busy', 'true');
        form.setAttribute('aria-busy', 'true');
        setFeedback('Consultando la API v1…', 'loading');

        try {
            const payload = await getJson(
                `${endpoint}?q=${encodeURIComponent(query)}&per_page=10`,
                { signal: controller.signal }
            );

            render(payload, query);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            clearResults();
            setFeedback(
                error.status === 401
                    ? 'Tu sesión expiró. Vuelve a iniciar sesión para consultar la API.'
                    : error.message,
                'error'
            );
        } finally {
            submit?.removeAttribute('aria-busy');
            form.removeAttribute('aria-busy');
        }
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search();
    });

    input.addEventListener('input', () => {
        window.clearTimeout(debounce);
        debounce = window.setTimeout(search, 350);
    });

    form.addEventListener('reset', () => {
        window.setTimeout(() => {
            clearResults();
            setFeedback('Escribe un nombre, CI, teléfono o procedencia para buscar.', 'info');
            input.focus();
        }, 0);
    });

    setFeedback('Escribe un nombre, CI, teléfono o procedencia para buscar.', 'info');
}
