/**
 * Cliente HTTP mínimo para la API v1 basada en fetch.
 *
 * - Envía cookies de sesión (credentials: same-origin) para que el panel pueda
 *   consumir su propia API sin exponer tokens en el HTML.
 * - Añade el token CSRF en peticiones que modifican datos.
 * - Normaliza los errores en una ApiError con status y payload.
 */
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

export class ApiError extends Error {
    constructor(message, status, payload = null) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.payload = payload;
    }
}

export async function apiFetch(path, { method = 'GET', body, signal, headers = {} } = {}) {
    const requestHeaders = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...headers,
    };

    const options = {
        method,
        credentials: 'same-origin',
        signal,
        headers: requestHeaders,
    };

    if (body !== undefined) {
        requestHeaders['Content-Type'] = 'application/json';
        options.body = JSON.stringify(body);
    }

    if (method !== 'GET' && csrfToken !== '') {
        requestHeaders['X-CSRF-TOKEN'] = csrfToken;
    }

    const response = await fetch(path, options);
    const isJson = (response.headers.get('content-type') ?? '').includes('application/json');
    const payload = isJson ? await response.json().catch(() => null) : null;

    if (!response.ok) {
        throw new ApiError(
            payload?.message ?? `La API respondió con el código ${response.status}.`,
            response.status,
            payload
        );
    }

    return payload;
}

export function getJson(path, options = {}) {
    return apiFetch(path, { ...options, method: 'GET' });
}
