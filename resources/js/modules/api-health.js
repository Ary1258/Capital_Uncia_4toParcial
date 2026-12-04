/**
 * Comprueba GET /api/v1/salud y actualiza los indicadores [data-api-health].
 */
export function initApiHealth() {
    const nodes = document.querySelectorAll('[data-api-health]');

    if (nodes.length === 0) {
        return;
    }

    fetch('/api/v1/salud', {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            return response.json();
        })
        .then((payload) => {
            const connected = payload?.status === 'ok' && payload?.database === 'connected';

            nodes.forEach((node) => {
                node.textContent = connected ? 'API v1 conectada' : 'API v1 con errores';
                node.dataset.state = connected ? 'ok' : 'error';
            });
        })
        .catch(() => {
            nodes.forEach((node) => {
                node.textContent = 'API v1 sin conexión';
                node.dataset.state = 'error';
            });
        });
}
