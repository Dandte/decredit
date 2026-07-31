# Despliegue de DEKREDIT en Coolify

Guia para publicar la plataforma en un servidor gestionado con [Coolify](https://coolify.io).

## Que contiene la imagen

Un solo contenedor con `nginx` + `php-fpm` + `supervisor`:

| Proceso | Que hace |
| --- | --- |
| `nginx` | Sirve `public/` y pasa PHP a php-fpm. Escucha en el **puerto 8080** |
| `php-fpm` | PHP 8.3 con OPcache y JIT activados |
| `queue` | `queue:work` (desactivable con `RUN_QUEUE_WORKER=false`) |
| `scheduler` | `schedule:work`, equivale al cron de Laravel (`RUN_SCHEDULER=false` para apagarlo) |

Los assets de Vite se compilan durante el build, así que **no** hay que subir `public/build` al repositorio.

En cada arranque, [docker/entrypoint.sh](docker/entrypoint.sh):

1. Verifica que exista `APP_KEY` y aborta si falta.
2. Ajusta permisos de `storage/` y `bootstrap/cache/`.
3. Crea el symlink `public/storage`.
4. Espera a que la base de datos acepte conexiones (máx. `DB_WAIT_TIMEOUT`, 60s).
5. Corre `migrate --force` (si `RUN_MIGRATIONS=true`) y, opcionalmente, los seeders.
6. Regenera los caches de config, rutas, vistas y eventos.

---

## Opción A — Docker Compose (recomendada)

Despliega la app junto con MySQL y Redis. Coolify genera el dominio y las contraseñas.

1. En Coolify: **New Resource → Docker Compose** (o *Public/Private Repository* y elige el build pack **Docker Compose**).
2. Conecta este repositorio, rama `main`.
3. **Docker Compose Location**: `docker-compose.yaml`.
4. En **Environment Variables**, añade como mínimo:

   ```
   APP_KEY=base64:cxhOtAB3C2JsvwN3S3oOJja9w36so9NZCxPMREu5kZE=
   APP_NAME=DEKREDIT
   RUN_SEEDERS=true
   ```

   > `APP_KEY` de arriba está recién generada y no se ha usado en ningún sitio; puedes
   > usarla o crear otra con `php artisan key:generate --show`. **No** reutilices la de
   > tu `.env` local.
   >
   > `RUN_SEEDERS=true` solo para el **primer** despliegue: crea roles, permisos y los
   > usuarios de prueba. Pásalo a `false` y redespliega inmediatamente después.

5. Añade las credenciales reales de Evolution API (WhatsApp):

   ```
   EVOLUTION_API_URL=https://tu-evolution.host
   EVOLUTION_API_KEY=...
   EVOLUTION_INSTANCE=VALIDACIONES
   ```

   También se pueden configurar después desde `/admin/whatsapp`, que tiene prioridad
   sobre estas variables.

6. Asigna el dominio al servicio `app` en el puerto `8080` y activa **Generate SSL**.
7. **Deploy**.

Coolify rellena solo: `SERVICE_FQDN_APP_8080` (dominio), `SERVICE_USER_MYSQL`,
`SERVICE_PASSWORD_MYSQL`, `SERVICE_PASSWORD_MYSQLROOT` y `SERVICE_PASSWORD_REDIS`.

---

## Opción B — Solo Dockerfile + base de datos gestionada

Si prefieres que MySQL y Redis sean recursos independientes de Coolify (con backups
gestionados desde su panel):

1. Crea primero los recursos **MySQL 8** y **Redis** en el mismo proyecto/servidor.
2. **New Resource → Private/Public Repository**, build pack **Dockerfile**.
3. **Port Exposed**: `8080`. **Health check path**: `/up`.
4. Añade a mano las variables de entorno de la tabla siguiente, usando las URLs
   internas que muestra Coolify para MySQL y Redis como `DB_HOST` / `REDIS_HOST`.
5. Declara los volúmenes persistentes (ver más abajo).

### Variables de entorno

Obligatorias:

| Variable | Valor |
| --- | --- |
| `APP_KEY` | `base64:...` (`php artisan key:generate --show`) |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://tu-dominio.com` — sin barra final |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_PORT` | host interno de MySQL / `3306` |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | credenciales de MySQL |

Recomendadas:

| Variable | Valor | Nota |
| --- | --- | --- |
| `APP_NAME` | `DEKREDIT` | |
| `APP_TIMEZONE` | `America/Bogota` | |
| `APP_LOCALE` | `es` | |
| `LOG_CHANNEL` | `stderr` | Para que los logs salgan en el panel de Coolify |
| `LOG_LEVEL` | `warning` | |
| `SESSION_DRIVER` | `database` | |
| `SESSION_SECURE_COOKIE` | `true` | Obligatorio con HTTPS |
| `QUEUE_CONNECTION` | `database` | |
| `CACHE_STORE` | `redis` o `database` | `redis` requiere el recurso Redis |
| `REDIS_HOST` / `REDIS_PORT` / `REDIS_PASSWORD` | credenciales de Redis | Solo si usas Redis |
| `MAIL_MAILER` | `smtp` | `log` descarta los correos |

Control del arranque:

| Variable | Default | Nota |
| --- | --- | --- |
| `RUN_MIGRATIONS` | `true` | |
| `RUN_SEEDERS` | `false` | `true` solo en el primer despliegue |
| `RUN_QUEUE_WORKER` | `true` | |
| `RUN_SCHEDULER` | `true` | |
| `DB_WAIT_TIMEOUT` | `60` | Segundos de espera a la base de datos |

Integraciones (todas arrancan en modo simulado):

```
EVOLUTION_API_URL=      EVOLUTION_API_KEY=      EVOLUTION_INSTANCE=
DATACREDITO_SIMULATED=true    DATACREDITO_API_KEY=    DATACREDITO_API_SECRET=
VERIFF_SIMULATED=true         VERIFF_API_KEY=         VERIFF_SHARED_SECRET=
ENROLLMENT_SIMULATED=true     ENROLLMENT_API_KEY=     ENROLLMENT_API_URL=
```

Al pasar cualquiera a `false`, rellena también sus credenciales.
`VERIFF_CALLBACK_URL` debe apuntar a `https://tu-dominio.com/webhooks/veriff`.

---

## Volúmenes persistentes

Los archivos que suben los usuarios (imágenes de marcas, logos de la plataforma) van a
`storage/app/public`. **Sin volumen se borran en cada despliegue.**

La Opción A ya los declara. Con la Opción B, añádelos en *Storages*:

| Ruta en el contenedor | Contenido |
| --- | --- |
| `/var/www/html/storage/app/public` | Archivos públicos subidos |
| `/var/www/html/storage/app/private` | Archivos privados |

No montes `/var/www/html/storage` completo: taparía los directorios de
`storage/framework` que Laravel necesita.

---

## Primer despliegue: usuarios

Con `RUN_SEEDERS=true`, `DatabaseSeeder` crea roles, permisos y estos usuarios
(contraseña `password` en todos):

| Email | Rol |
| --- | --- |
| `admin@dekredit.com` | admin |
| `empresa@dekredit.com` | administrador_empresa |
| `asesor@dekredit.com` | asesor |

**Cambia las tres contraseñas en cuanto entres.** `DemoDataSeeder` también inserta datos
de ejemplo; si no los quieres, deja `RUN_SEEDERS=false` y crea el primer admin a mano
desde el terminal de Coolify:

```bash
php artisan db:seed --class=RoleAndPermissionSeeder --force
php artisan tinker
```

---

## Verificación

- `https://tu-dominio.com/up` → JSON de estado de Laravel. Es la ruta del healthcheck.
- Los logs del contenedor deben mostrar las líneas `[entrypoint] ...` sin errores.
- `https://tu-dominio.com/login` debe cargar con estilos (si no, los assets de Vite no
  se compilaron: revisa el log del build).

---

## Problemas frecuentes

**`APP_KEY no esta definida`** — el contenedor se detiene a propósito. Añade `APP_KEY`.

**CSS/JS sin cargar, o mixed content** — `APP_URL` debe ser exactamente el dominio con
`https://` y sin barra final. El middleware `trustProxies` de
[bootstrap/app.php](bootstrap/app.php) ya maneja el proxy de Coolify.

**Imágenes subidas que desaparecen** — falta el volumen en `storage/app/public`.

**`SQLSTATE[HY000] [2002]`** — `DB_HOST` incorrecto. Dentro de la red de Coolify es el
nombre del servicio (`mysql` en la Opción A), no `127.0.0.1`.

**Cambié una variable y no surte efecto** — la config se cachea al arrancar. Redespliega
o reinicia el contenedor.

**El build tarda mucho la primera vez** — se compilan extensiones de PHP. Los
despliegues siguientes reutilizan la caché de capas de Docker.

---

## Comandos útiles (terminal de Coolify)

```bash
php artisan migrate:status
php artisan queue:failed
php artisan about
php artisan tinker
```

No uses `php artisan optimize:clear` en producción sin volver a cachear después:
la app quedaría sin caches hasta el siguiente reinicio.
