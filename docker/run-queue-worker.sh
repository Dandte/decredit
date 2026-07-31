#!/bin/bash
# Worker de colas de Laravel. Si RUN_QUEUE_WORKER=false se queda inactivo
# (sin salir) para que supervisor no lo reinicie en bucle.
set -e

if [ "${RUN_QUEUE_WORKER:-true}" != "true" ]; then
    echo "[queue] RUN_QUEUE_WORKER=${RUN_QUEUE_WORKER}, worker desactivado."
    exec sleep infinity
fi

exec php /var/www/html/artisan queue:work \
    --sleep=3 \
    --tries=3 \
    --max-time=3600 \
    --backoff=10
