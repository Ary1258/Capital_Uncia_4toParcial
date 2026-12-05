# Despliegue de Capital Uncia en Aiven + Render

Guía operativa del proyecto Laravel 12 (PHP 8.2) con MySQL: API v1, seguridad,
Docker multi-etapa y despliegue gratuito en Render.

---

## Fase 1 — Auditoría del proyecto local

| Elemento | Encontrado |
|---|---|
| PHP local | 8.2.12 (XAMPP, ZTS) |
| Laravel | 12.75.0 (`composer.json` exige `php ^8.2`) |
| Node / npm | 24.22.1 / npm 11.x (el build corre en Docker con `node:22-alpine`) |
| Base de datos | MySQL/MariaDB 10.4.32 local, BD `capital_uncia` |
| Tablas | `empresa`, `oficina`, `bus`, `asiento`, `viaje`, `pasajero`, `boleto`, `detalle_boleto` |
| Datos | Las 8 tablas estaban vacías (0 filas) |
| Modelos | 8 modelos Eloquent con claves primarias personalizadas (`ci_pasajero`, `placa`, etc.) |
| Controladores web | CRUD completo de `pasajeros`, `empresas`, `buses`, `asientos`, `viajes`, `boletos` y `detalle-boletos` + dashboard |
| Rutas web | `/` dashboard; `Route::resource(...)` para los 7 módulos |
| Vistas | Layout compartido con Tailwind/Vite, dashboard y vistas index/create/edit (más `boletos.show`) |
| Autenticación / roles | Implementada: sesión web (`LoginController`) + tokens Bearer SHA-256 para la API. Un solo rol administrador |
| `.sql` | No existía. Se generó `database/schema/capital_uncia.sql` desde MySQL local |
| Migraciones del dominio | No existían. Se crearon 8 migraciones idempotentes (ver nota) |
| Git | El directorio no era un repositorio Git |
| Docker | Docker no está instalado en esta máquina; el build se validará en Render |

> **Nota:** el usuario administrador y el token demo se crean con
> `AdminUserSeeder` (idempotente), que el entrypoint ejecuta en cada arranque.
> Las credenciales demo están en `README.md`; cámbialas en producción.

### Migraciones idempotentes

Las migraciones nuevas (`database/migrations/2026_01_01_*.php`: 8 tablas de
dominio, `api_tokens` y la columna `username`) son idempotentes: las tablas
comprueban `Schema::hasTable(...)` y la columna comprueba `Schema::hasColumn(...)`.
Por eso:

- Si importas el `.sql` en Aiven, no intentan recrear tablas existentes.
- Si arrancas con una BD vacía, crean el esquema completo.

El entrypoint ejecuta `php artisan migrate --force` en cada arranque; es seguro en ambos casos.
Además ejecuta `php artisan db:seed --class=AdminUserSeeder`, que crea el usuario
demo y el token de la API solo si no existen.

### Dump y datos de demostración

`database/schema/capital_uncia.sql` contiene el DDL exacto de las 8 tablas con sus
claves foráneas, `SET FOREIGN_KEY_CHECKS=0` y los datos de demostración (1 empresa
Capital Uncia con 5 oficinas, 3 buses con propietarios personas, 110 asientos,
6 viajes, 8 pasajeros, 5 boletos y 7 detalles), listo para importar en MySQL 8.

Los mismos datos se pueden regenerar en local con:

```powershell
php artisan db:seed --class=DemoDataSeeder
```

El seeder es idempotente: se puede ejecutar varias veces sin duplicar registros.
`DatabaseSeeder` también lo invoca, así que `php artisan migrate:fresh --seed`
deja la base lista con datos.

---

## Fase 2 — API RESTful versionada

Archivos:

- `routes/api.php` (registrado en `bootstrap/app.php` con `api:`)
- `app/Http/Controllers/Api/ApiController.php` → health check
- `app/Http/Controllers/Api/ResourceController.php` → CRUD base reutilizable
- `app/Http/Controllers/Api/{Pasajero,Empresa,Bus,Asiento,Viaje,Boleto,DetalleBoleto}Controller.php`

Todas las rutas van bajo `/api/v1`, con `throttle:60,1` (60 req/min por IP) y nombres
`api.v1.*` para no chocar con las rutas Blade (`route('pasajeros.index')` sigue
apuntando al CRUD web).

**Autenticación:** `/api/v1/salud` es pública (healthcheck de Render). El resto
usa el middleware `api.auth`, que acepta:

1. La cookie de sesión del panel (fetch del mismo origen).
2. `Authorization: Bearer <token>` para Postman/curl/apps.

El token se guarda como hash SHA-256 en `api_tokens`. Se emite con
`php artisan api:token Ary1258 --name="Postman"` y solo se
muestra una vez. Sin credenciales, la API responde `401` con
`WWW-Authenticate: Bearer`.

| Método | Ruta | Descripción | Códigos |
|---|---|---|---|
| GET | `/api/v1/salud` | Ping real a MySQL (`SELECT 1`), público | 200 / 503 |
| GET | `/api/v1/{recurso}` | Listado paginado y búsqueda `?q=` | 200, 400, 401, 429 |
| GET | `/api/v1/{recurso}/{id}` | Detalle | 200, 401, 404 |
| POST | `/api/v1/{recurso}` | Crear | 201, 401, 422 |
| PUT/PATCH | `/api/v1/{recurso}/{id}` | Actualizar | 200, 401, 404, 422 |
| DELETE | `/api/v1/{recurso}/{id}` | Eliminar | 204, 401, 404 |

Recursos: `pasajeros`, `empresas`, `buses`, `asientos`, `viajes`, `boletos`,
`detalle-boletos`.

Respuesta de listado:

```json
{
  "data": [ ... ],
  "meta": { "current_page": 1, "per_page": 15, "last_page": 1, "total": 0, "query": "" },
  "links": { "first": "...", "prev": null, "next": null, "last": "..." }
}
```

`per_page` fuera de 1–100 devuelve `400`. `q` busca en las columnas relevantes de
cada recurso (por ejemplo, en pasajeros: CI, nombres, apellidos, teléfono y
procedencia). Errores de validación devuelven `422` con `message` y `errors`.
Cualquier excepción en `/api/*` se renderiza como JSON (configurado con
`shouldRenderJsonWhen` en `bootstrap/app.php`).

Ejemplos:

```powershell
# Público
curl.exe -i https://TU-SERVICIO.onrender.com/api/v1/salud

# Token + búsqueda
curl.exe -i -H "Accept: application/json" `
  -H "Authorization: Bearer $env:API_DEMO_TOKEN" `
  "https://TU-SERVICIO.onrender.com/api/v1/pasajeros?q=Ana"

# Crear
curl.exe -i -X POST https://TU-SERVICIO.onrender.com/api/v1/pasajeros `
  -H "Content-Type: application/json" -H "Accept: application/json" `
  -H "Authorization: Bearer $env:API_DEMO_TOKEN" `
  -d '{\"ci_pasajero\":\"12345678\",\"nombres\":\"Ana\",\"apellidos\":\"Perez\"}'
```

Para Postman, importa `docs/postman/CapitalUncia.postman_collection.json` y el
environment de producción (`docs/postman/CapitalUncia.produccion.postman_environment.json`).

---

## Fase 3 — Endurecimiento de seguridad

1. **`app/Http/Middleware/SecurityHeaders.php`** (global, registrado con
   `$middleware->append(...)`):
   - `X-Content-Type-Options: nosniff`
   - `X-Frame-Options: SAMEORIGIN`
   - `X-XSS-Protection: 1; mode=block`
   - `Referrer-Policy: strict-origin-when-cross-origin`
   - `Permissions-Policy` restrictiva y HSTS cuando la petición es HTTPS
2. **HTTPS forzado:** `AppServiceProvider::boot()` ejecuta
   `URL::forceScheme('https')` solo cuando `APP_ENV=production`.
   Además `bootstrap/app.php` confía en los proxies (`trustProxies(at: '*')`) para
   detectar correctamente `X-Forwarded-Proto` detrás de Render.
3. **Sesiones:** producción usa `SESSION_DRIVER=cookie` (sin tabla `sessions`,
   sin pérdida de sesión al reiniciar el contenedor), `SESSION_SECURE_COOKIE=true`
   y `SESSION_SAME_SITE=lax`. `CACHE_STORE=file` porque Render no persiste disco,
   pero el rate limiter solo necesita cache efímera. `QUEUE_CONNECTION=sync`.
4. **Login web:** `LoginController` con `Auth::attempt`, regeneración de sesión,
   `throttle:10,1` y logout que invalida la sesión y el token CSRF.
5. **Tokens de API:** tabla `api_tokens`, hash SHA-256, middleware `api.auth`
   (Bearer o sesión). El token demo se define con `API_DEMO_TOKEN` y se crea en
   `AdminUserSeeder`; en producción se rota con `php artisan api:token ...`.
6. **Cabeceras de la API:** `401` incluye `WWW-Authenticate: Bearer`; el
   healthcheck `/api/v1/salud` queda público.

---

## Fase 4 — Docker + Nginx

Archivos:

- `Dockerfile` (multi-etapa: `node:22-alpine` → `php:8.2-fpm-alpine` + Nginx)
- `docker/nginx/default.conf.template` (escucha `${PORT}`, gzip, headers, FastCGI a `127.0.0.1:9000`)
- `docker/php/php.ini` (opcache, `expose_php=Off`, límites)
- `docker/php/www.conf` (pool PHP-FPM en localhost)
- `docker/entrypoint.sh` (genera config Nginx con `$PORT`, permisos, migraciones,
  `config:cache`, `route:cache`, `view:cache`, arranca PHP-FPM y Nginx)
- `.dockerignore`, `compose.yaml`

Prueba local (requiere Docker Desktop, no instalado en esta máquina):

```powershell
docker compose up --build
# http://localhost:8000  y  http://localhost:8000/api/v1/salud
docker compose down
```

Notas:

- No se cachea la configuración en el build (las variables de Render no existen ahí).
  Se cachea en el entrypoint, en tiempo de ejecución.
- `php artisan route:cache` funciona porque todas las rutas web usan controladores
  (el dashboard es un `__invoke`, no un closure).
- Nginx escucha en `$PORT` (Render lo inyecta; por defecto 10000).

---

## Fase 5 — MySQL en Aiven

1. Crea cuenta en <https://console.aiven.io>.
2. **Create service → MySQL → Free plan** (elige la región más cercana, p. ej. `aws-sa-east-1`
   o `google-northamerica-northeast1`).
3. Espera a que el servicio esté `Running` y abre **Overview → Connection information**.
   Copia:
   - Host (ej. `mysql-xxxx-xxxx.aivencloud.com`)
   - Port (Aiven usa un puerto propio, **no 3306**)
   - User (`avnadmin`)
   - Password (`AVNS_...`)
   - Database name (`defaultdb`)
4. (Recomendado) Descarga **CA Certificate** (`ca.pem`) y guárdalo como
   `docker/certs/aiven-ca.pem`. Luego define en Render
   `MYSQL_ATTR_SSL_CA=/var/www/html/docker/certs/aiven-ca.pem`.
   Aiven no obliga TLS, pero sin CA el tráfico no va cifrado.

### Importar el dump (PowerShell)

Opción A — cliente `mysql` de XAMPP (usa `cmd /c` porque PowerShell no soporta `<`):

```powershell
cmd /c "C:\xampp\mysql\bin\mysql.exe --host=HOST --port=PUERTO --user=avnadmin --password --ssl-mode=REQUIRED --database=defaultdb < database\schema\capital_uncia.sql"
```

Opción B — script PHP PDO incluido (pide la contraseña de Aiven y verifica tablas):

```powershell
php database/import_aiven.php `
  --host=HOST --port=PUERTO --database=defaultdb `
  --user=avnadmin --password=TU_PASSWORD `
  --file=database/schema/capital_uncia.sql `
  --ca=docker/certs/aiven-ca.pem
```

El script imprime `SHOW TABLES` y el conteo de filas por tabla. Debes ver las 8 tablas.

Verificación manual:

```powershell
cmd /c "C:\xampp\mysql\bin\mysql.exe --host=HOST --port=PUERTO --user=avnadmin --password --ssl-mode=REQUIRED --database=defaultdb -e \"SHOW TABLES;\""
```

---

## Fase 6 — GitHub + Render

### Variables para Render

`render.yaml` ya define el servicio Docker, el health check y las variables no
sensibles. En el panel de Render debes completar las marcadas con `sync: false`:

| Variable | Valor |
|---|---|
| `APP_KEY` | salida de `php artisan key:generate --show` (formato `base64:...`) |
| `APP_URL` | `https://NOMBRE-DEL-SERVICIO.onrender.com` (la URL real que asigne Render) |
| `DB_HOST` | host de Aiven |
| `DB_PORT` | puerto de Aiven |
| `DB_USERNAME` | `avnadmin` |
| `DB_PASSWORD` | password de Aiven |

`DB_DATABASE=defaultdb`, `APP_ENV=production`, `APP_DEBUG=false`,
`SESSION_DRIVER=cookie`, `CACHE_STORE=file` y `QUEUE_CONNECTION=sync` ya están fijados.

### Generar APP_KEY

```powershell
php artisan key:generate --show
```

Copia la salida completa (incluido `base64:`) en la variable `APP_KEY` de Render.

### Subir a GitHub

```powershell
git init -b main
git add .
git commit -m "Preparar Capital Uncia para produccion (API v1, Docker, Render)"
git remote add origin https://github.com/TU-USUARIO/capital-uncia.git
git push -u origin main
```

> `.env` está en `.gitignore`; nunca se sube. `vendor`, `node_modules` y
> `public/build` tampoco se versionan (el Dockerfile los reconstruye).

### Crear el Blueprint en Render

1. Entra a <https://dashboard.render.com> → **New +** → **Blueprint**.
2. Conecta tu cuenta de GitHub y selecciona el repositorio.
3. Render detecta `render.yaml` y muestra el servicio `capital-uncia`.
4. Rellena las variables `sync: false` (tabla anterior).
5. Pulsa **Apply / Create Resources**.
6. Sigue el build en **Logs**. El primer build tarda varios minutos (npm + composer + extensiones PHP).

Si el nombre `capital-uncia` ya está ocupado, Render pedirá otro nombre; actualiza
`APP_URL` con la URL final y haz **Manual Deploy → Deploy latest commit**.

---

## Fase 7 — Verificación en producción

1. **Web:** abre `https://TU-SERVICIO.onrender.com/` → debe redirigir a `/login`.
   Inicia sesión con el usuario demo y recorre los módulos Pasajeros, Empresas,
   Buses, Asientos, Viajes, Boletos y Detalle. Verifica cookies `Secure` en
   DevTools → Application → Cookies y el logout.
2. **Salud:** `curl.exe -i https://TU-SERVICIO.onrender.com/api/v1/salud`
   debe devolver `200` y `{"status":"ok","database":"connected"}`.
3. **Datos:** `GET /api/v1/pasajeros` con `Authorization: Bearer <token>`; sin
   token debe devolver `401`. Ejecuta la colección Postman.
4. **Consulta API:** abre `/consulta`, busca un pasajero y confirma que la tabla
   se llena con la respuesta JSON.
5. **Cabeceras:** en DevTools → Network → Response Headers deben aparecer
   `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` y, en HTTPS, HSTS.
6. **Rate limit:** más de 60 peticiones en un minuto a `/api/v1/*` devuelve `429`.

### Errores frecuentes

| Síntoma | Causa / solución |
|---|---|
| Build falla en `npm ci` | `package-lock.json` desincronizado: ejecuta `npm install` y haz commit del lock |
| `No application encryption key` | `APP_KEY` vacío o inválido en Render |
| `SQLSTATE[HY000] [2002]` / timeout | `DB_HOST`/`DB_PORT` incorrectos; usa el puerto de Aiven, no 3306 |
| `[3159] insecure transport` | Añade `MYSQL_ATTR_SSL_CA` con el `ca.pem` de Aiven |
| `500` solo en páginas web | Revisa **Logs** de Render; suele ser `APP_URL`/`APP_KEY` o migración |
| Sesión se pierde | `SESSION_DRIVER=cookie` y `SESSION_SECURE_COOKIE=true`; no uses `database` sin tabla `sessions` |
| CSS/JS 404 | El stage de Node no generó `public/build`; revisa el log de `npm run build` |
| `419 Page Expired` | Falta `@csrf` en un formulario o cambió `APP_KEY` |
| Arranque lento tras inactividad | Plan free de Render duerme el servicio (~50 s de cold start) |

Los logs en vivo están en Render → servicio → **Logs**; Laravel escribe a `stderr`
(`LOG_CHANNEL=stderr`).

---

## Comandos útiles

```powershell
# Local
php artisan route:list --path=api
php artisan test
npm run build

# Caches en producción (se ejecutan solos en el entrypoint)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Redeploy tras un fix
git add .
git commit -m "fix: ..."
git push
```

---

## Pendientes recomendados (no bloquean el despliegue)

- Añadir autenticación (Laravel Breeze) y roles/permisos si el sistema los requiere.
- CRUD web para `empresa`, `bus`, `viaje`, `boleto`, `asiento` (hoy solo existen
  modelos/controladores vacíos y la API).
- Backups automáticos de Aiven y/o `mysqldump` programado.
- Mover uploads a S3/Cloudinary si se añaden archivos (el disco de Render es efímero).
