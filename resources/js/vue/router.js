import { createRouter, createWebHashHistory } from 'vue-router';
import BuscadorView from './views/BuscadorView.vue';
import EndpointsView from './views/EndpointsView.vue';

/**
 * Rutas de la isla Vue. Se usa hash history para no interferir con las rutas
 * del panel Laravel: /consulta#/ y /consulta#/endpoints.
 */
export default createRouter({
    history: createWebHashHistory(),
    routes: [
        {
            path: '/',
            name: 'buscador',
            component: BuscadorView,
        },
        {
            path: '/endpoints',
            name: 'endpoints',
            component: EndpointsView,
        },
        {
            path: '/:pathMatch(.*)*',
            redirect: '/',
        },
    ],
});
