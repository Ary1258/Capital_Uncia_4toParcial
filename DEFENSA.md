# Guía de defensa — Capital Uncia

Resumen técnico y recorrido de demostración para presentar el proyecto.

---

## 1. Pitch corto (30 segundos)

> Capital Uncia es un sistema web de venta de pasajes de buses desarrollado con
> Laravel 12 y MySQL. Permite administrar empresas, flota, asientos, viajes,
> pasajeros, boletos y el detalle de cada venta. Tiene una interfaz web con
> Tailwind, una API REST versionada en `/api/v1`, validaciones, reglas de
> integridad y está preparado para desplegarse con Docker en Render usando una
> base de datos MySQL en Aiven.

---

## 2. Estado actual (lo que puedes defender hoy)

| Aspecto | Estado | Evidencia |
|---|---|---|
| CRUD web de los 7 módulos | ✅ Terminado | Dashboard + rutas web protegidas |
| API REST versionada | ✅ Terminado | Rutas `/api/v1` con token o sesión |
| Base de datos relacional | ✅ Terminada | 8 tablas con claves foráneas y restricciones |
| Datos de demostración | ✅ Cargados | 1 empresa (Capital Uncia con 5 oficinas separadas en Uncia, Cochabamba, Llallagua, Sucre y Oruro), 3 buses con propietarios personas, 110 asientos, 6 viajes, 8 pasajeros, 5 boletos, 7 detalles |
| Validaciones y reglas de negocio | ✅ Implementadas | Ver sección 5 |
| Seguridad básica | ✅ Implementada | Cabeceras, CSRF, HTTPS en producción, cookies seguras |
| Login y sesión | ✅ Implementado | `LoginController`, usuario demo, rutas `guest`/`auth` |
| Autenticación de la API | ✅ Implementada | Bearer token SHA-256 o sesión web |
| JavaScript modular + fetch | ✅ Implementado | Módulos ES, validación, repetidor de oficinas y confirmaciones |
| Framework frontend | ✅ Vue 3 + Vue Router | Isla en `/consulta#/` con componentes, rutas y estado reactivo |
| Colección Postman | ✅ Incluida | `docs/postman/` (colección + 2 environments) |
| Pruebas automatizadas | ✅ 23 pruebas / 126 aserciones | `php artisan test` |
| Diseño responsive | ✅ Terminado | Flex/Grid, 360/768/1280 px sin desbordamiento, Lighthouse 100 |
| Docker + Nginx | ✅ Configurado | `Dockerfile`, `docker/`, `compose.yaml` |
| Despliegue en Render + Aiven | ⏳ Preparado, no ejecutado | `render.yaml`, `DEPLOY.md` |
| Roles/permisos | ❌ Un solo rol administrador | Ver limitaciones |

**Conclusión para la defensa:** el sistema funciona completo en local y se puede
demostrar de principio a fin, incluido el login, el consumo de la API con
JavaScript y la colección Postman. Lo que no se puede mostrar aún es la URL en
producción.

---

## 3. Tecnologías

- **Backend:** PHP 8.2, Laravel 12 (MVC, Eloquent ORM, validación, middleware).
- **Base de datos:** MySQL/MariaDB. En producción: MySQL de Aiven.
- **Frontend:** Blade + Tailwind CSS 4 + **Vue 3 + Vue Router** (isla en `/consulta`) + Vite 7.
- **Pruebas:** PHPUnit / Laravel Testing.
- **Despliegue:** Docker multi-etapa (Node + PHP-FPM) + Nginx + Render.
- **Control de versiones:** Git (5+ commits locales).

---

## 3.1 Frontend: HTML5 semántico y CSS responsive

### HTML5 semántico y válido

- **Landmarks**: `<header>`, `<nav>`, `<main id="contenido">`, `<aside>` y `<footer>`.
- **Accesibilidad**: enlace "Saltar al contenido principal", `aria-current="page"`
  en la navegación y `aria-label` en cada `nav`.
- **Breadcrumb** con `<nav aria-label="Ruta de navegación">` + `<ol><li>`.
- **Tablas** con `<caption>` (oculto visualmente), `<thead>` y
  `<th scope="col">`.
- **Fechas** con `<time datetime="...">`.
- **Formularios** con `<label for>`, `required` y token CSRF.
- **Mensajes** con `role="status"` (éxito) y `role="alert"` (error).
- `lang="es"`, `meta description` y `theme-color`.

Se renderizaron y validaron con `html-validate` las 23 páginas del panel, más el
login y `/consulta` (incluida su versión montada con Vue): **0 errores**.

```powershell
npx --yes html-validate --config .htmlvalidate.json "ruta/a/html/*.html"
```

Reglas desactivadas por ser de estilo o generadas por el framework:
`void-style`, `no-trailing-whitespace`, `valid-autocomplete` (la genera `@csrf`
de Laravel) y `no-inline-style` (barra de progreso dinámica). El resto de reglas
semánticas de HTML5 permanece activo.

### CSS responsive (Flex/Grid)

- Tailwind CSS 4 + Vite, tipografía **Manrope**.
- **Flex** para sidebar, navegación y tarjetas; **Grid** para dashboard y
  formularios.
- Breakpoints: `sm` 640, `md` 768, `lg` 1024, `xl` 1280.
- Sidebar fija en escritorio (≥1024 px) y barra horizontal en móvil.
- Dashboard: tarjetas de **2 → 3 → 6 columnas**; formularios de **1 → 2**.
- Tablas: contenedor `overflow-x-auto` con scroll interno, sin desbordar la
  página; corregido con `min-w-0` en las tarjetas del dashboard.
- Probado a **360, 768 y 1280 px**: `overflowX = 0` en dashboard, pasajeros,
  formulario, boleto, asientos y viajes.
- Respeta `prefers-reduced-motion`.

### Diseño propio y UX consistente

- Identidad visual: sidebar `slate-950`, acento índigo→sky y fondo con
  degradados.
- Fotografías de la flota de **Transporte Capital Uncia** en el login y en la
  galería “Nuestra flota”, con `alt` descriptivo, `loading="lazy"` en la galería
  y créditos en `docs/IMAGENES.md`.
- Componentes homogéneos: tarjetas, pills de estado, botones, tablas,
  breadcrumb, mensajes y paginación.
- Paginación propia en español: "Mostrando 1 a 15 de 110 registros".
- **Lighthouse** en dashboard y formulario: **Accessibility 100,
  Best Practices 100, SEO 100**.

### JavaScript modular, Vue 3 y consumo de la API

El panel es Blade renderizado en servidor, pero la interactividad está en módulos
ES reales (sin JavaScript inline) y la página `/consulta` es una **isla Vue 3**
con componentes, rutas y estado reactivo. Todo se empaqueta con Vite:

| Archivo | Qué demuestra |
|---|---|
| `resources/js/app.js` | Punto de entrada e inicialización de módulos globales |
| `resources/js/lib/http.js` | Cliente `fetch` con CSRF, cookies de sesión y errores tipados |
| `resources/js/modules/api-health.js` | Consulta `/api/v1/salud` y pinta el estado de la API |
| `resources/js/modules/form-validation.js` | Validación progresiva (`checkValidity`/`reportValidity`) y `aria-invalid` |
| `resources/js/modules/confirm-actions.js` | Confirmación accesible de acciones destructivas con `data-confirm` |
| `resources/js/vue/main.js` | Monta la isla Vue en `#consulta-app` |
| `resources/js/vue/router.js` | Rutas hash `#/` (buscador) y `#/endpoints` |
| `resources/js/vue/components/` | `SearchForm`, `PassengerTable` y `ApiHealthBadge` (props/emits) |
| `resources/js/vue/views/BuscadorView.vue` | `ref`/`computed`/`watch`, debounce, `AbortController` y fetch a la API |

La página **`/consulta`** es la prueba de que no hay datos quemados: el usuario
escribe y `BuscadorView` llama a `GET /api/v1/pasajeros?q=`, guarda la respuesta
en estado reactivo y renderiza la tabla con interpolación de Vue (escapada
automática, sin `innerHTML`). También demuestra navegación entre vistas con Vue
Router. El mismo endpoint responde a un token Bearer en Postman.

Verificado en navegador: login, búsqueda de “Ana” (1 resultado), cambio de ruta a
`#/endpoints`, indicador de salud en “API v1 conectada” y **0 errores de consola**.

---

## 4. Modelo de datos

8 tablas relacionadas:

```
empresa (id_empresa)
   ├── oficina (id_oficina)  [ciudad, dirección y teléfono por oficina]
   └── bus (placa)
         ├── asiento (id_asiento)  [único por bus: placa + nro_asiento]
         └── viaje (id_viaje)
               ├── boleto (id_boleto)  [nro_control único]
               └── detalle_boleto (id_detalle)
                     ├── pasajero (ci_pasajero)
                     └── asiento (id_asiento)
```

Restricciones importantes:

- `detalle_boleto`: un pasajero no se repite en el mismo boleto
  (`id_boleto + ci_pasajero`).
- `detalle_boleto`: un asiento no se vende dos veces en el mismo viaje
  (`id_viaje + id_asiento`).
- `asiento`: número único por bus (`placa + nro_asiento`).
- `boleto`: número de control único.
- Claves foráneas con `ON UPDATE CASCADE` para mantener integridad referencial.

---

## 5. Reglas de negocio implementadas

- No se puede eliminar una **empresa** con buses registrados.
- No se puede eliminar un **bus** con asientos o viajes.
- No se puede eliminar un **pasajero** con boletos.
- No se puede eliminar un **boleto** con pasajeros asignados.
- No se puede eliminar un **viaje** con boletos.
- Un **asiento** debe pertenecer al bus del viaje seleccionado.
- Un asiento ocupado no se puede asignar dos veces en el mismo viaje.
- La **recaudación** suma solo boletos con estado `PAGADO`.
- Estados controlados:
  - Viaje: `PROGRAMADO`, `EN_CURSO`, `FINALIZADO`, `CANCELADO`.
  - Boleto: `PAGADO`, `RESERVADO`, `ANULADO`.

---

## 6. API REST (`/api/v1`)

| Método | Ruta | Resultado |
|---|---|---|
| GET | `/api/v1/salud` | `200` + ping real a MySQL |
| GET | `/api/v1/{recurso}` | Listado paginado |
| GET | `/api/v1/{recurso}/{id}` | Detalle o `404` |
| POST | `/api/v1/{recurso}` | `201` o `422` |
| PUT/PATCH | `/api/v1/{recurso}/{id}` | `200`, `404` o `422` |
| DELETE | `/api/v1/{recurso}/{id}` | `204` o `404` |

Recursos: `pasajeros`, `empresas`, `buses`, `asientos`, `viajes`, `boletos`,
`detalle-boletos`.

Características:

- Prefijo de versión `v1`.
- **Autenticación:** `Authorization: Bearer <token>` (clientes externos) o la
  cookie de sesión del panel (fetch del mismo origen). `/salud` es pública para
  el healthcheck de Render.
- **Token personal:** se guarda como hash SHA-256 (`api_tokens`), se emite con
  `php artisan api:token Ary1258` y nunca se vuelve a mostrar.
- Límite de 60 peticiones por minuto (`throttle:60,1`) → `429`.
- Paginación con `page` y `per_page` (1–100); fuera de rango → `400`.
- Búsqueda con `q` (máximo 100 caracteres) sobre columnas relevantes de cada
  recurso.
- Errores siempre en JSON para rutas `api/*`; sin credenciales → `401` con
  `WWW-Authenticate: Bearer`.
- Nombres de ruta `api.v1.*` para no chocar con las rutas web.

Ejemplos para la demo:

```powershell
# Pública
curl.exe -i http://127.0.0.1:8000/api/v1/salud

# Con token
curl.exe -s -H "Accept: application/json" `
  -H "Authorization: Bearer cu_demo_9f3a7c1e5b2d4a6f8c0e1d3b5a7c9e2f" `
  "http://127.0.0.1:8000/api/v1/pasajeros?q=Ana&per_page=5"

# Sin token → 401
curl.exe -i http://127.0.0.1:8000/api/v1/pasajeros

# Crear
curl.exe -i -X POST http://127.0.0.1:8000/api/v1/pasajeros `
  -H "Content-Type: application/json" -H "Accept: application/json" `
  -H "Authorization: Bearer cu_demo_9f3a7c1e5b2d4a6f8c0e1d3b5a7c9e2f" `
  -d '{\"ci_pasajero\":\"11112222\",\"nombres\":\"Demo\",\"apellidos\":\"Defensa\"}'
```

**Postman:** importar `docs/postman/CapitalUncia.postman_collection.json` y el
environment `CapitalUncia.local.postman_environment.json`. La colección incluye
pruebas automáticas (200/201/204/401/404/422) y guarda el CI creado en una
variable para encadenar GET → PUT → DELETE.

---

## 7. Seguridad implementada

- Middleware global `SecurityHeaders`:
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `X-XSS-Protection: 1; mode=block`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy` restrictiva y HSTS en HTTPS.
- Protección CSRF en todos los formularios (`@csrf`) y en el fetch de mutaciones.
- **Login por sesión** con `Auth::attempt`, throttling de 10 intentos/minuto y
  regeneración del ID de sesión; logout invalida la sesión y el token CSRF.
- Rutas web protegidas por el middleware `auth`; invitados → `/login`.
- **Tokens de API** guardados como hash SHA-256, comparados en el middleware
  `api.auth` y ocultos en la serialización del modelo.
- Validación de entrada en cada controlador.
- Eloquent ORM con consultas parametrizadas (previene inyección SQL).
- Escapado automático de salida con Blade (`{{ }}`).
- En producción: `APP_DEBUG=false`, HTTPS forzado, cookies `Secure`, proxies confiables.
- Sesiones con driver `cookie` para contenedores efímeros.
- Rate limiting en la API y en el login.

---

## 8. Pruebas

```powershell
php artisan test
```

Resultado actual: **23 pruebas, 126 aserciones, todas pasan.**

Cubren:

- Salud de la API contra la base de datos.
- Listado paginado y búsqueda `q` (incluye acentos).
- `401` sin credenciales, token inválido y flujo CRUD completo de pasajeros vía API.
- Sesión web autenticada consumiendo la API (mismo middleware).
- Página `/consulta` con el punto de montaje de Vue.
- Validación `422` y recurso inexistente `404`.
- Login correcto, contraseña inválida, logout e invitados redirigidos.
- Flujo web completo: empresa → bus → asiento → viaje → pasajero → boleto → detalle.
- Protección al eliminar un bus con viajes.
- Asiento ocupado dos veces en el mismo viaje.

---

## 9. Recorrido de demo sugerido (5–7 minutos)

1. **Login** (`/login`): entrar con usuario `Ary1258` y contraseña `password`;
   señalar que sin sesión cualquier ruta del panel redirige al login.
2. **Dashboard** (`/`): métricas, próximos viajes, últimas ventas, recaudación,
   la galería “Nuestra flota” y el indicador de salud de la API.
3. **Pasajeros**: listado; abrir “Nuevo pasajero” y mostrar la validación en
   cliente (dejar un campo vacío) y la validación del servidor.
4. **Empresas → Buses → Asientos**: mostrar relaciones y validaciones.
5. **Viajes**: crear un viaje seleccionando bus y estado.
6. **Boletos**: vender un boleto y abrir su detalle (`show`).
7. **Detalle de boletos**: asignar pasajero y asiento; intentar repetir asiento
   para demostrar la validación.
8. **Consulta API** (`/consulta`): buscar “Ana” y mostrar que la tabla se pinta
   con la isla Vue 3 contra `/api/v1/pasajeros?q=`; cambiar a la pestaña
   `Endpoints` y mostrar el estado “API v1 conectada”.
9. **API + Postman**: abrir `/api/v1/salud`, ejecutar la colección (200/201/204)
   y mostrar el `401` sin token en la pestaña Seguridad.
10. **Pruebas**: ejecutar `php artisan test` y mostrar el resultado.
11. **Código**: mostrar `routes/web.php`, `routes/api.php`, un controlador, el
    middleware `AuthenticateApi`, `resources/js/lib/http.js` y
    `resources/js/vue/views/BuscadorView.vue`.

> Si el inge pide crear datos en vivo, respeta el orden:
> Empresa → Bus → Asiento → Viaje → Pasajero → Boleto → Detalle.

---

## 10. Posibles preguntas del inge y respuestas

**¿Por qué Laravel?**
Porque implementa MVC, ORM seguro, validación, migraciones, middleware y pruebas
integradas; reduce código repetitivo y facilita el despliegue.

**¿Cómo evitas la inyección SQL?**
Uso Eloquent y el query builder con consultas parametrizadas; no concateno SQL
con datos del usuario. Además valido todas las entradas.

**¿Dónde está la lógica de negocio?**
En los controladores (validaciones y reglas), reforzada en la base de datos con
claves foráneas y restricciones `unique`.

**¿Qué pasa si intentas borrar una empresa con buses?**
El sistema lo bloquea y muestra un mensaje; igual ocurre con buses, viajes,
pasajeros y boletos con registros relacionados.

**¿Cómo garantizas que un asiento no se venda dos veces?**
Doble control: validación en el controlador y restricción `unique` en la tabla
`detalle_boleto` (`id_viaje + id_asiento`).

**¿Por qué la API está versionada?**
Para permitir cambios futuros sin romper clientes existentes; hoy todo vive bajo
`/api/v1`.

**¿Cómo se desplegaría?**
Docker multi-etapa construye assets con Node y ejecuta PHP-FPM + Nginx. Render
construye la imagen y se conecta a MySQL de Aiven; las variables sensibles se
configuran en el panel. La guía está en `DEPLOY.md`.

**¿Cómo implementaste el login?**
El panel usa sesión con `Auth::attempt`, rutas `guest`/`auth`, throttling y
regeneración de sesión. El usuario demo lo crea `AdminUserSeeder`. La API acepta
además tokens Bearer para clientes externos. Lo que no existe es un sistema de
roles/permisos granulares.

**¿Cómo funciona la autenticación de la API?**
El middleware `api.auth` acepta una sesión web activa o un token Bearer. El token
se guarda como hash SHA-256 en `api_tokens`; si coincide y no expiró, autentica al
usuario y actualiza `last_used_at`. Sin credenciales responde `401`.

**¿El frontend consume la API o usa datos quemados?**
La página `/consulta` es una isla Vue 3 que usa `fetch` contra
`/api/v1/pasajeros?q=`, guarda la respuesta en estado reactivo y pinta la tabla.
El dashboard sí es server-rendered con Blade, que es el patrón MVC de Laravel.

**¿Qué mejorarías?**
Roles y permisos, recuperación de contraseña, reportes/PDF, pruebas de carga,
despliegue real y backups automáticos de la base de datos.

---

## 11. Limitaciones (decirlas con honestidad)

- **Un solo rol (administrador).** No hay permisos granulares ni recuperación de
  contraseña.
- **No hay reportes ni impresión de boletos.**
- **No hay pasarela de pago**; el estado del boleto se registra manualmente.
- **El panel principal es server-rendered con Blade**; `/consulta` demuestra una
  isla Vue 3 con componentes, estado y rutas, no una SPA completa.
- **El despliegue en Render/Aiven está preparado pero aún no ejecutado.**
- **No hay pruebas de carga** ni monitoreo en producción.
- El token demo es público a propósito para la evaluación; debe rotarse antes de
  un uso real.
- La contraseña local de MySQL es la de XAMPP (`root` sin contraseña); en
  producción se usan variables de entorno.

---

## 12. Comandos útiles para la defensa

```powershell
# Levantar el sistema
php artisan serve

# Ver rutas web y API
php artisan route:list
php artisan route:list --path=api

# Ejecutar pruebas
php artisan test

# Recargar datos demo (idempotente)
php artisan db:seed --class=DemoDataSeeder

# Estado de Git
git log --oneline
```

Abrir: `http://127.0.0.1:8000` (o `http://localhost/CapitalUncia/public`).
Si se ve sin estilos: **Ctrl + F5**.
