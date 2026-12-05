# Capital Uncia

Sistema web de venta de pasajes de buses: administra empresas, flota, asientos, viajes, pasajeros, boletos y el detalle de cada venta. Incluye panel web (Blade + Tailwind), una isla **Vue 3** para consultar la API, autenticación por sesión, API REST versionada con tokens, pruebas automatizadas y despliegue con Docker + Nginx en Render usando MySQL de Aiven.

> Proyecto académico. La lógica de negocio se mantuvo sobre el modelo original de 7 tablas y se amplió con oficinas independientes, autenticación, API v1, interfaz responsive, JavaScript modular, Vue 3 y contenedores.

---

## Contenido

- [Demo y credenciales](#demo-y-credenciales)
- [Funcionalidades](#funcionalidades)
- [Stack](#stack)
- [Arquitectura](#arquitectura)
- [Modelo de datos](#modelo-de-datos)
- [Instalación local](#instalación-local)
- [Autenticación](#autenticación)
- [API REST v1](#api-rest-v1)
- [JavaScript del frontend](#javascript-del-frontend)
- [Pruebas](#pruebas)
- [Docker, Render y Aiven](#docker-render-y-aiven)
- [Seguridad](#seguridad)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Documentación](#documentación)
- [Limitaciones y siguientes pasos](#limitaciones-y-siguientes-pasos)

---

## Demo y credenciales

| Elemento | Valor |
|---|---|
| Panel web | `http://localhost:8000` (local) |
| Usuario demo | `Ary1258` |
| Correo demo | `admin@capitaluncia.test` (también sirve para iniciar sesión) |
| Contraseña demo | `password` |
| Token API demo | `cu_demo_9f3a7c1e5b2d4a6f8c0e1d3b5a7c9e2f` |
| Salud de la API | `GET /api/v1/salud` (pública) |

El usuario y el token los crea `AdminUserSeeder` de forma idempotente. En producción cambia la contraseña y rota el token.

---

## Funcionalidades

### Panel web
- Dashboard con métricas de viajes, pasajeros, boletos y recaudación (solo boletos `PAGADO`).
- CRUD completo de **empresas, buses, asientos, viajes, pasajeros, boletos y detalle de boletos**.
- Vista de detalle del boleto con sus pasajeros/asientos.
- Reglas de integridad: no eliminar buses con viajes, no repetir asiento en un viaje, no borrar pasajeros con boletos.
- Búsqueda en vivo de pasajeros con **Vue 3** contra la propia API (`fetch`, estado reactivo y rutas hash).
- Interfaz responsive (Flex/Grid), HTML5 semántico, foco visible, `prefers-reduced-motion`.
- Galería **Nuestra flota** y fondos con imágenes de referencia de Transporte Capital Uncia (créditos en `docs/IMAGENES.md`).
- Mensajes de éxito/error con `role="status"` / `role="alert"` y validación en cliente + servidor.

### API REST v1
- 7 recursos con `GET/POST/PUT/PATCH/DELETE`, JSON y códigos HTTP estándar.
- Autenticación por **Bearer token** o por **sesión web** (fetch del panel).
- Búsqueda `?q=`, paginación `?page=&per_page=`, validación con 422 y 400.
- Rate limiting de 60 peticiones/minuto.
- Health check con ping real a MySQL.
- Middleware de seguridad en todas las respuestas.

### Infraestructura
- Dockerfile multi-etapa (Node + PHP 8.2 FPM + Nginx).
- `compose.yaml` con MySQL 8 y volumen persistente.
- Blueprint `render.yaml`, entrypoint con migraciones y seed idempotente.
- Guía de despliegue en `DEPLOY.md`.

---

## Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.2, Laravel 12 (MVC, Eloquent, validación, middleware) |
| Base de datos | MySQL 8 / MariaDB (local y Aiven) |
| Frontend | Blade, Tailwind CSS 4, Vue 3 + Vue Router, JavaScript ES modules, Vite 7 |
| Autenticación | Sesión web + tokens personales SHA-256 |
| Pruebas | PHPUnit / Laravel Testing (SQLite en memoria) |
| Servidor | Nginx + PHP-FPM (Docker), Apache/XAMPP en local |
| Despliegue | Render (Docker) + Aiven MySQL |

---

## Arquitectura

```mermaid
flowchart LR
    U[Usuario] -->|HTTPS| N[Nginx<br/>server_tokens off + gzip]
    N -->|FastCGI 127.0.0.1:9000| L[Laravel 12<br/>PHP-FPM]
    L -->|Eloquent / PDO| D[(MySQL<br/>Aiven / local)]
    U -->|fetch /api/v1| N
    L -->|Blade + Vite| U
```

Flujo de una petición web: ruta → middleware (`SecurityHeaders`, `auth`) → controlador → modelo Eloquent → vista Blade.
Flujo API: `/api/v1` → `throttle:60,1` → `api.auth` (sesión o token) → `ResourceController` → JSON.

Capas principales:

- **Rutas:** `routes/web.php` (panel), `routes/api.php` (API v1), `bootstrap/app.php` (registro y middleware).
- **Controladores web:** un controlador por módulo; validación con `$request->validate()` y reglas de negocio.
- **Controladores API:** `Api\ResourceController` base + un controlador por recurso (modelo, clave primaria, reglas, relaciones y columnas de búsqueda).
- **Modelos:** 8 modelos Eloquent con claves primarias personalizadas (`ci_pasajero`, `placa`, etc.).
- **Vistas:** layout compartido (`resources/views/layouts/app.blade.php`), dashboard, CRUDs, login y consulta API.

---

## Modelo de datos

8 tablas normalizadas con claves foráneas, `ON UPDATE CASCADE` y restricciones `UNIQUE`:

```mermaid
erDiagram
    EMPRESA ||--o{ OFICINA : tiene
    EMPRESA ||--o{ BUS : administra
    BUS ||--o{ ASIENTO : equipa
    BUS ||--o{ VIAJE : opera
    VIAJE ||--o{ BOLETO : emite
    BOLETO ||--o{ DETALLE_BOLETO : contiene
    VIAJE ||--o{ DETALLE_BOLETO : incluye
    PASAJERO ||--o{ DETALLE_BOLETO : compra
    ASIENTO ||--o{ DETALLE_BOLETO : ocupa

    EMPRESA {
        int id_empresa PK
        string nombre_empresa
        string telefono
    }
    OFICINA {
        int id_oficina PK
        int id_empresa FK
        string ciudad
        string direccion
        string telefono
    }
    BUS {
        string placa PK
        string propietario
        string tipo_bus
        int capacidad
        int id_empresa FK
    }
    ASIENTO {
        int id_asiento PK
        int nro_asiento
        int piso
        string ubicacion
        string placa FK
    }
    VIAJE {
        int id_viaje PK
        string origen
        string destino
        date fecha_partida
        time hora_salida
        string placa FK
        string estado
    }
    PASAJERO {
        string ci_pasajero PK
        string nombres
        string apellidos
        int edad
        string telefono
        string genero
        string procedencia
    }
    BOLETO {
        int id_boleto PK
        string nro_control
        datetime fecha_compra
        decimal monto_total
        string estado
        int id_viaje FK
    }
    DETALLE_BOLETO {
        int id_detalle PK
        int id_boleto FK
        string ci_pasajero FK
        int id_viaje FK
        int id_asiento FK
        decimal monto
    }
```

Restricciones destacadas:

- `asiento (placa, nro_asiento)` único.
- `detalle_boleto (id_boleto, ci_pasajero)` único: un pasajero no se repite en la misma compra.
- `detalle_boleto (id_viaje, id_asiento)` único: un asiento no se vende dos veces en el mismo viaje.
- `boleto.nro_control` único.

El dump con esquema + datos demo está en `database/schema/capital_uncia.sql`. Las migraciones de dominio son idempotentes (`Schema::hasTable`) para poder importar ese dump sin conflictos.

---

## Instalación local

Requisitos: PHP 8.2+, Composer, Node 20+, MySQL/MariaDB.

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# Crea la base de datos capital_uncia en MySQL y ajusta DB_* en .env
php artisan migrate --seed
npm install
npm run build                 # o npm run dev para desarrollo
php artisan serve
```

Abre `http://127.0.0.1:8000` e inicia sesión con las credenciales demo.

Comandos útiles:

```bash
php artisan test
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=DemoDataSeeder
php artisan api:token Ary1258 --name="Mi token"
npm run build
```

> En esta máquina (PowerShell) usa `npm.cmd` si `npm.ps1` está bloqueado por la política de scripts.

Datos demo: 1 empresa (Capital Uncia con 5 oficinas separadas en Uncia, Cochabamba, Llallagua, Sucre y Oruro), 3 buses con propietarios personas, 110 asientos, 6 viajes, 8 pasajeros, 5 boletos y 7 detalles.

---

## Autenticación

- Login/logout por sesión (`LoginController`, `routes/web.php`).
- Todas las rutas del panel están protegidas con `auth`; los invitados van a `/login`.
- Formulario con CSRF, `autocomplete`, `required`, throttling de 10 intentos/minuto y regeneración de sesión.
- La API acepta:
  1. **Sesión web** (fetch del mismo origen, sin exponer tokens en el HTML).
  2. **Token Bearer** para clientes externos (Postman, curl, apps).

Crear un token nuevo:

```bash
php artisan api:token Ary1258 --name="Postman"
```

El valor se muestra una sola vez; en la base solo se guarda su hash SHA-256. El token demo se crea desde `AdminUserSeeder` y debe rotarse en producción.

---

## API REST v1

Base: `{{APP_URL}}/api/v1`
Autenticación: `Authorization: Bearer <token>` o cookie de sesión.
Formato: `Accept: application/json`.

| Método | Ruta | Descripción | Códigos |
|---|---|---|---|
| GET | `/api/v1/salud` | Ping real a MySQL | 200 / 503 |
| GET | `/api/v1/{recurso}` | Listado paginado y búsqueda `?q=` | 200, 400, 401, 429 |
| GET | `/api/v1/{recurso}/{id}` | Detalle | 200, 401, 404 |
| POST | `/api/v1/{recurso}` | Crear | 201, 401, 422 |
| PUT/PATCH | `/api/v1/{recurso}/{id}` | Actualizar | 200, 401, 404, 422 |
| DELETE | `/api/v1/{recurso}/{id}` | Eliminar | 204, 401, 404 |

Recursos: `pasajeros`, `empresas`, `buses`, `asientos`, `viajes`, `boletos`, `detalle-boletos`.

Parámetros de listado:

- `page` (entero ≥ 1)
- `per_page` (1–100, por defecto 15)
- `q` (texto, máximo 100; busca en columnas relevantes de cada recurso)

Ejemplo de listado:

```json
{
  "data": [ ... ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "last_page": 1,
    "total": 8,
    "query": "Ana"
  },
  "links": {
    "first": "http://localhost:8000/api/v1/pasajeros?page=1",
    "prev": null,
    "next": null,
    "last": "http://localhost:8000/api/v1/pasajeros?page=1"
  }
}
```

Ejemplos con curl:

```bash
# Público
curl -H "Accept: application/json" http://localhost:8000/api/v1/salud

# Token
curl -H "Accept: application/json" \
     -H "Authorization: Bearer cu_demo_9f3a7c1e5b2d4a6f8c0e1d3b5a7c9e2f" \
     "http://localhost:8000/api/v1/pasajeros?q=Ana"

# Crear
curl -X POST http://localhost:8000/api/v1/pasajeros \
     -H "Accept: application/json" \
     -H "Content-Type: application/json" \
     -H "Authorization: Bearer <token>" \
     -d '{"ci_pasajero":"12345678","nombres":"Ana","apellidos":"Pérez"}'
```

Errores:

- `400` parámetros de consulta inválidos.
- `401` sin token ni sesión; incluye `WWW-Authenticate: Bearer`.
- `404` recurso inexistente.
- `422` validación fallida (`message` + `errors`).
- `429` límite de 60 req/min por cliente.

Colección Postman: `docs/postman/CapitalUncia.postman_collection.json`
Environments: `docs/postman/CapitalUncia.local.postman_environment.json` y `...produccion...`.

---

## JavaScript del frontend

El panel principal es server-rendered con Blade. La página **Consulta API**
(`/consulta`) es una **isla Vue 3** con componentes, rutas hash y estado reactivo
que consume la API real; no usa datos quemados.

```text
resources/js/
  app.js                     Punto de entrada global (salud, validación, confirmaciones)
  lib/http.js                Cliente fetch con CSRF, cookies y ApiError
  modules/api-health.js      Indicador de /api/v1/salud en el layout
  modules/form-validation.js Validación progresiva y aria-invalid
  modules/confirm-actions.js Confirmaciones con data-confirm
  vue/main.js                Monta la isla Vue en #consulta-app
  vue/router.js              Rutas hash: #/ (buscador) y #/endpoints
  vue/ConsultaApp.vue        Layout de la isla + navegación + estado de la API
  vue/components/            SearchForm, PassengerTable, ApiHealthBadge
  vue/views/                 BuscadorView (fetch reactivo) y EndpointsView
```

`BuscadorView` usa `ref`/`computed`/`watch`, debounce de 350 ms, `AbortController`
y el cliente compartido `lib/http.js`. La tabla se renderiza con interpolación de
Vue (escapada automática), nunca con `innerHTML`.

La búsqueda se puede probar en `/consulta` (con sesión iniciada) o con token en
Postman: `GET /api/v1/pasajeros?q=Ana&per_page=10`.

---

## Pruebas

```bash
php artisan test
```

Cobertura actual: **23 pruebas / 126 aserciones**.

- CRUD web de los 7 módulos y reglas de negocio.
- Login, logout, invitados redirigidos y credenciales inválidas.
- API: salud, 401, token inválido, sesión web, listado, búsqueda, CRUD, 422 y 404.
- Página `/consulta` (punto de montaje Vue) y CRUD web de los 7 módulos.
- Validación de asientos duplicados y borrado protegido de buses.

También se validó el HTML renderizado con `html-validate` (0 errores) y se revisó responsive en 360/768/1280 px. Ver `DEFENSA.md`.

---

## Docker, Render y Aiven

```bash
docker compose up --build
```

- App: `http://localhost:8000` (Nginx + PHP-FPM en un solo contenedor).
- MySQL: `localhost:3307`, volumen `mysql-data`, dump inicial desde `database/schema/capital_uncia.sql`.
- El entrypoint ejecuta `migrate --force`, `AdminUserSeeder` (idempotente), `config:cache`, `route:cache` y `view:cache`.

Render:

1. Sube el repositorio a GitHub.
2. Crea un Blueprint desde `render.yaml`.
3. Configura las variables marcadas `sync: false` (`APP_KEY`, `APP_URL`, `DB_*` de Aiven).
4. Despliega y verifica `/api/v1/salud`, el login y los módulos.

El paso a paso completo está en [`DEPLOY.md`](DEPLOY.md).

---

## Seguridad

- Cabeceras globales: `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, `Permissions-Policy` y HSTS en HTTPS.
- CSRF en todos los formularios y en el fetch de mutaciones.
- Validación en servidor con reglas de Laravel y consultas Eloquent parametrizadas (sin SQL concatenado).
- Tokens API guardados como hash SHA-256; nunca se serializan.
- Contraseñas con bcrypt; sesión regenerada al iniciar sesión.
- Rate limiting en API (60/min) y login (10/min).
- HTTPS forzado en producción y cookies `Secure`.
- `.env` fuera de Git (`.gitignore`) y secretos de Render con `sync: false`.
- Nginx con `server_tokens off` y sin exponer `X-Powered-By`.

Checklist de producción: cambiar contraseña demo, rotar `API_DEMO_TOKEN`, definir `APP_KEY`, habilitar TLS de Aiven si aplica y revisar logs.

---

## Estructura del proyecto

```text
app/
  Console/Commands/CreateApiToken.php
  Http/Controllers/            CRUD web + Auth/LoginController
  Http/Controllers/Api/        API v1 (ResourceController base)
  Http/Middleware/             SecurityHeaders, AuthenticateApi
  Models/                      8 modelos de dominio + User + ApiToken
database/
  migrations/                  users (+ username)/cache/jobs + 8 tablas + api_tokens
  seeders/                     AdminUserSeeder, DemoDataSeeder
  schema/capital_uncia.sql     DDL + datos demo para Aiven
docker/                        nginx, php.ini, entrypoint
docs/postman/                  colección y environments
docs/IMAGENES.md               créditos y origen de las fotos
public/images/transporte/      fotos de la flota usadas en login y panel
resources/
  css/app.css                  Tailwind + estados JS
  js/                          app.js, lib/http.js y módulos de UI
  js/vue/                      isla Vue 3 (componentes, rutas, vistas)
  views/                       layout, dashboard, CRUDs, auth, api-demo
routes/
  web.php                      login + panel + CRUDs
  api.php                      API v1
tests/Feature/                 ApiTest, AuthTest, WebCrudTest
Dockerfile  compose.yaml  render.yaml
DEPLOY.md  DEFENSA.md  README.md
```

---

## Documentación

- [`DEFENSA.md`](DEFENSA.md): guía de exposición, arquitectura, reglas, demo y preguntas frecuentes.
- [`DEPLOY.md`](DEPLOY.md): despliegue en Aiven + Render, importación SQL y troubleshooting.

---

## Limitaciones y siguientes pasos

- Un solo rol (administrador); no hay permisos granulares ni recuperación de contraseña.
- El panel principal es server-rendered con Blade; `/consulta` demuestra una isla Vue 3 con componentes, estado y rutas, no una SPA completa.
- El token demo es público a propósito para la evaluación; rótalo antes de un uso real.
- El despliegue público requiere las credenciales de Aiven y la URL del repositorio GitHub.

Siguientes pasos sugeridos: roles/permisos, recuperación de contraseña, exportación de reportes y CI con GitHub Actions.
