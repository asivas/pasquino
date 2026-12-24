#!/bin/bash
# Corre dentro del contenedor: cada caso en su propio proceso, de a cuatro. Escribe /salida/<caso>.
cd /pruebas
php caso.php --lista | { [ -n "$FILTRO" ] && grep -E "$FILTRO" || cat; } > /salida/.lista
xargs -P4 -I{} sh -c 'timeout 40 php -d newrelic.enabled=0 caso.php {} > /salida/{} 2>&1; printf " [cod %s]" $? >> /salida/{}' < /salida/.lista
