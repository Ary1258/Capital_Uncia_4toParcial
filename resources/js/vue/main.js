import { createApp } from 'vue';
import App from './ConsultaApp.vue';
import router from './router';

/**
 * Isla Vue 3 del panel: se monta solo en /consulta.
 *
 * Blade entrega la URL de la API y la base de edición mediante atributos
 * `data-*`, de modo que el componente no depende de rutas escritas a mano.
 */
const mountPoint = document.getElementById('consulta-app');

if (mountPoint) {
    const app = createApp(App);

    app.provide('apiEndpoint', mountPoint.dataset.endpoint ?? '/api/v1/pasajeros');
    app.provide('editBase', mountPoint.dataset.editBase ?? '/pasajeros');
    app.provide('healthUrl', mountPoint.dataset.healthUrl ?? '/api/v1/salud');

    app.use(router);
    app.mount(mountPoint);
}
