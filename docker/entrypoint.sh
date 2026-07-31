#!/bin/bash
# Arranque del contenedor de DEKREDIT.
# Todo lo que depende de variables de entorno (caches, migraciones) se hace aqui
# y no en el build, porque la imagen se construye sin acceso a la configuracion.
set -euo pipefail

APP_DIR=/var/www/html
cd "$APP_DIR"

log() { echo "[entrypoint] $*"; }

# ---------------------------------------------------------------------------
# 1. Comprobaciones minimas de configuracion
# ---------------------------------------------------------------------------
if [ -z "${APP_KEY:-}" ]; then
    log "ERROR: APP_KEY no esta definida."
    log "Genera una con: php artisan key:generate --show"
    log "y guardala como variable de entorno APP_KEY en Coolify."
    exit 1
fi

# ---------------------------------------------------------------------------
# 2. Permisos de escritura (los volumenes montados nacen como root)
# ---------------------------------------------------------------------------
log "Preparando storage y bootstrap/cache..."
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# ---------------------------------------------------------------------------
# 3. Descartar caches heredados de un arranque anterior
# ---------------------------------------------------------------------------
# Se hace antes que cualquier otro comando de artisan para que todos vean la
# configuracion actual. A proposito no se usa `optimize:clear`: incluye
# `cache:clear`, que golpea la base de datos o Redis (puede no estar lista aun)
# y borraria el cache de aplicacion en cada reinicio.
log "Limpiando caches de bootstrap..."
php artisan config:clear --no-interaction
php artisan route:clear --no-interaction
php artisan view:clear --no-interaction
php artisan event:clear --no-interaction

# ---------------------------------------------------------------------------
# 4. Symlink public/storage -> storage/app/public
# ---------------------------------------------------------------------------
if [ ! -L public/storage ]; then
    rm -rf public/storage
    php artisan storage:link --quiet || log "AVISO: storage:link fallo, continuando."
    chown -h www-data:www-data public/storage 2>/dev/null || true
fi

# ---------------------------------------------------------------------------
# 5. Manifest de paquetes (se omitio en el build por falta de entorno)
# ---------------------------------------------------------------------------
php artisan package:discover --ansi

# ---------------------------------------------------------------------------
# 6. Esperar a la base de datos
# ---------------------------------------------------------------------------
if [ "${DB_CONNECTION:-mysql}" != "sqlite" ]; then
    DB_WAIT_TIMEOUT="${DB_WAIT_TIMEOUT:-60}"
    log "Esperando a la base de datos en ${DB_HOST:-mysql}:${DB_PORT:-3306} (max ${DB_WAIT_TIMEOUT}s)..."

    waited=0
    until php -r '
        $host = getenv("DB_HOST") ?: "127.0.0.1";
        $port = (int) (getenv("DB_PORT") ?: 3306);
        $conn = @fsockopen($host, $port, $errno, $errstr, 2);
        if (! $conn) { exit(1); }
        fclose($conn);
    '; do
        if [ "$waited" -ge "$DB_WAIT_TIMEOUT" ]; then
            log "ERROR: la base de datos no respondio tras ${DB_WAIT_TIMEOUT}s."
            exit 1
        fi
        sleep 2
        waited=$((waited + 2))
    done
    log "Base de datos disponible."
fi

# ---------------------------------------------------------------------------
# 7. Migraciones
# ---------------------------------------------------------------------------
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    log "Ejecutando migraciones..."
    php artisan migrate --force --no-interaction
else
    log "RUN_MIGRATIONS=${RUN_MIGRATIONS}, migraciones omitidas."
fi

# Solo para el primer despliegue: crea roles, permisos y usuarios base.
if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    log "Ejecutando seeders..."
    php artisan db:seed --force --no-interaction
fi

# ---------------------------------------------------------------------------
# 8. Caches de produccion
# ---------------------------------------------------------------------------
log "Generando caches de configuracion, rutas, vistas y eventos..."
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction
php artisan event:cache --no-interaction

# view:cache compila como root; devolver la propiedad a php-fpm.
chown -R www-data:www-data storage bootstrap/cache

log "Arrancando servicios: $*"
exec "$@"
