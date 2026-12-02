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
| CRUD web de los 7 módulos | ✅ Terminado | Dashboard + 47 rutas web |
| API REST versionada | ✅ Terminado | 36 rutas en `/api/v1` |
| Base de datos relacional | ✅ Terminada | 7 tablas con claves foráneas y restricciones |
| Datos de demostración | ✅ Cargados | 3 empresas, 3 buses, 110 asientos, 6 viajes, 8 pasajeros, 5 boletos, 7 detalles |
| Validaciones y reglas de negocio | ✅ Implementadas | Ver sección 5 |
| Seguridad básica | ✅ Implementada | Cabeceras, CSRF, HTTPS en producción, cookies seguras |
| Pruebas automatizadas | ✅ 11 pruebas / 75 aserciones | `php artisan test` |
| Diseño responsive | ✅ Terminado | Flex/Grid, 360/768/1280 px sin desbordamiento, Lighthouse 100 |
| Docker + Nginx | ✅ Configurado | `Dockerfile`, `docker/`, `compose.yaml` |
| Despliegue en Render + Aiven | ⏳ Preparado, no ejecutado | `render.yaml`, `DEPLOY.md` |
| Login y roles | ❌ No existe (nunca estuvo en el proyecto) | Ver limitaciones |

**Conclusión para la defensa:** el sistema funciona completo en local y se puede
demostrar de principio a fin. Lo que no se puede mostrar aún es la URL en
producción y el módulo de autenticación.

---

## 3. Tecnologías

- **Backend:** PHP 8.2, Laravel 12 (MVC, Eloquent ORM, validación, middleware).
- **Base de datos:** MySQL/MariaDB. En producción: MySQL de Aiven.
- **Frontend:** Blade + Tailwind CSS 4 + Vite.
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

Se renderizaron **23 páginas** (listados, formularios, detalle y dashboard) y se
validaron con `html-validate` usando `.htmlvalidate.json`: **0 errores**.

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
- Componentes homogéneos: tarjetas, pills de estado, botones, tablas,
  breadcrumb, mensajes y paginación.
- Paginación propia en español: "Mostrando 1 a 15 de 110 registros".
- **Lighthouse** en dashboard y formulario: **Accessibility 100,
  Best Practices 100, SEO 100**.

---

## 4. Modelo de datos

7 tablas relacionadas:

```
empresa (id_empresa)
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
- Límite de 60 peticiones por minuto (`throttle:60,1`) → `429`.
- Paginación con `page` y `per_page` (1–100); fuera de rango → `400`.
- Errores siempre en JSON para rutas `api/*`.
- Nombres de ruta `api.v1.*` para no chocar con las rutas web.

Ejemplos para la demo:

```powershell
curl.exe -i http://127.0.0.1:8000/api/v1/salud
curl.exe -s "http://127.0.0.1:8000/api/v1/pasajeros?per_page=5"
curl.exe -i -X POST http://127.0.0.1:8000/api/v1/pasajeros `
  -H "Content-Type: application/json" -H "Accept: application/json" `
  -d '{\"ci_pasajero\":\"11112222\",\"nombres\":\"Demo\",\"apellidos\":\"Defensa\"}'
```

---

## 7. Seguridad implementada

- Middleware global `SecurityHeaders`:
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `X-XSS-Protection: 1; mode=block`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy` restrictiva y HSTS en HTTPS.
- Protección CSRF en todos los formularios (`@csrf`).
- Validación de entrada en cada controlador.
- Eloquent ORM con consultas parametrizadas (previene inyección SQL).
- Escapado automático de salida con Blade (`{{ }}`).
- En producción: `APP_DEBUG=false`, HTTPS forzado, cookies `Secure`, proxies confiables.
- Sesiones con driver `cookie` para contenedores efímeros.
- Rate limiting en la API.

---

## 8. Pruebas

```powershell
php artisan test
```

Resultado actual: **11 pruebas, 75 aserciones, todas pasan.**

Cubren:

- Salud de la API contra la base de datos.
- Listado paginado.
- Flujo CRUD completo de pasajeros vía API.
- Validación `422` y recurso inexistente `404`.
- Flujo web completo: empresa → bus → asiento → viaje → pasajero → boleto → detalle.
- Protección al eliminar un bus con viajes.
- Asiento ocupado dos veces en el mismo viaje.

---

## 9. Recorrido de demo sugerido (5–7 minutos)

1. **Dashboard** (`/`): mostrar métricas, próximos viajes, últimas ventas y recaudación.
2. **Pasajeros**: listado con datos; abrir “Nuevo pasajero” y crear uno.
3. **Empresas → Buses → Asientos**: mostrar relaciones y validaciones.
4. **Viajes**: crear un viaje seleccionando bus y estado.
5. **Boletos**: vender un boleto y abrir su detalle (`show`).
6. **Detalle de boletos**: asignar pasajero y asiento; intentar repetir asiento para demostrar la validación.
7. **API**: abrir `/api/v1/salud` y `/api/v1/pasajeros` en el navegador o con `curl`.
8. **Pruebas**: ejecutar `php artisan test` y mostrar el resultado.
9. **Código**: mostrar `routes/web.php`, `routes/api.php`, un controlador y el modelo.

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

**¿Por qué no hay login?**
El proyecto original no incluía autenticación ni roles; no se eliminó nada. Se
puede agregar con Laravel Breeze y un paquete de permisos como siguiente etapa.

**¿Qué mejorarías?**
Autenticación y roles, reportes/PDF, pruebas de carga, despliegue real y backups
automáticos de la base de datos.

---

## 11. Limitaciones (decirlas con honestidad)

- **No hay login ni roles.** Es la carencia principal frente a un sistema real.
- **No hay reportes ni impresión de boletos.**
- **No hay pasarela de pago**; el estado del boleto se registra manualmente.
- **El despliegue en Render/Aiven está preparado pero aún no ejecutado.**
- **No hay pruebas de carga** ni monitoreo en producción.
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
