#!/bin/bash
# Scheduler de Laravel. schedule:work ejecuta las tareas definidas en
# routes/console.php cada minuto, sin necesidad de crontab.
set -e

if [ "${RUN_SCHEDULER:-true}" != "true" ]; then
    echo "[scheduler] RUN_SCHEDULER=${RUN_SCHEDULER}, scheduler desactivado."
    exec sleep infinity
fi

exec php /var/www/html/artisan schedule:work --no-interaction
