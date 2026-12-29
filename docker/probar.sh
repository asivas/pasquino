#!/bin/bash
# docker/probar.sh <imagen>   Prueba rápida de la imagen antes de publicarla: arranca, sirve y carga el framework.
# No reemplaza a pruebas/comparar, que compara el comportamiento con PHP 5.6.
set -euo pipefail
I=${1:?falta la imagen}; C=pasquino-probar-$$
trap 'docker rm -f $C >/dev/null 2>&1 || true' EXIT
docker run -d --name $C "$I" >/dev/null
docker exec $C sh -c 'echo "<?php echo \"php-ok\";" > public/prueba.php'
ok=; for _ in $(seq 20); do docker exec $C php -r 'exit(@file_get_contents("http://127.0.0.1/prueba.php")==="php-ok"?0:1);' && { ok=1; break; }; sleep 0.5; done
[ "$ok" ] || { echo "FALLA: Apache no responde"; docker logs $C 2>&1 | tail -20; exit 1; }
docker exec $C php -r '
foreach (array("SistemaFCE/modulo/BaseMod.class.php","SistemaFCE/dao/DaoBase.class.php","Auth.php","MDB2.php","HTML/QuickForm.php") as $f) require_once $f;
foreach (array("mysqli","pdo_mysql","gd","intl","zip","tidy","gettext","bcmath","soap") as $e) if (!extension_loaded($e)) { echo "falta $e\n"; exit(1); }
foreach (array("/sistemafce/","/js/jquery/") as $r) { @file_get_contents("http://127.0.0.1$r"); if (strpos($http_response_header[0]," 404")) { echo "no sirve $r\n"; exit(1); } }'
docker exec $C sh -c 'command -v lp composer >/dev/null' || { echo "FALLA: falta lp o composer"; exit 1; }
M=$(docker exec $C apache2ctl -M 2>/dev/null); for m in rewrite headers proxy proxy_http; do grep -q " ${m}_module" <<<"$M" || { echo "FALLA: falta el módulo $m"; exit 1; }; done
docker exec -u root $C git init -q /var/www/app
docker exec $C git -C /var/www/app rev-parse --git-dir >/dev/null || { echo "FALLA: git no lee un checkout de otro usuario"; exit 1; }
[ "$(docker exec $C id -u)" != 0 ] || { echo "FALLA: corre como root"; exit 1; }
echo PASA
