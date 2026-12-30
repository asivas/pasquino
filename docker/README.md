# Imagen Docker de Pasquino 3.0 (PHP 8)

Imagen base para correr apps hechas sobre Pasquino (econtrol, horarios, etc.) en Kubernetes.
Reemplaza a `asivas/pasquino:2.1-*` (Ubuntu + PHP 5.6 + supervisor + git clone en runtime).

## Qué trae

- `php:8.3-apache` (Debian bookworm). La versión se cambia con `--build-arg PHP_VERSION=8.4`.
- Framework copiado en `/var/pasquino` **en build** (no se clona en runtime) y agregado al `include_path`
  (`.:/usr/local/lib/php:/var/pasquino`), así `require 'SistemaFCE/modulo/BaseMod.class.php'` funciona igual que antes.
- Paquetes PEAR del framework (Auth, MDB2 + mysqli, HTML_QuickForm, Log, DB, Mail, ...) en `/usr/local/lib/php`, adaptados a PHP 8 con `docker/php/patch-pear-php8.php` (Auth y HTML_QuickForm no tienen versión nueva).
- `docker/php/pasquino-prepend.php` (auto_prepend_file): mysqli sin excepciones y reemplazos de `create_function` y `get_magic_quotes_*` para código heredado.
- Extensiones: mysqli, pdo_mysql, gd, intl, zip, tidy, gettext, bcmath, soap, opcache.
  (`mcrypt`, `xmlrpc` y `mysql_*` ya no existen en PHP 8.)
- Aliases de Apache de los recursos de pasquino (`/js/jquery`, `/bootstrap`, `/ckeditor`, `/sistemafce`, ...)
  generados desde `.alias_apache.conf`.
- `lp` para imprimir (el servidor se indica con `CUPS_SERVER`) y los módulos `proxy` y `proxy_http` de Apache, sin ninguna ruta
  configurada: cada app monta la suya en `/etc/apache2/conf-enabled/`.
- `composer` disponible para que cada app instale sus dependencias en build.
- Zona horaria `America/Argentina/Buenos_Aires` y locale `es_AR.UTF-8`.
- Hardening de PHP de la imagen 2.1 (`docker/php/99-hardening.ini`).

## Diferencias pensadas para k8s

| 2.1 (PHP 5.6) | 3.0 |
|---|---|
| `git clone` del framework y de la app al arrancar | Todo se copia en build; el contenedor es inmutable |
| supervisor + apache como root en :80 | `apache2-foreground` como `www-data` en :80, configurable con `APACHE_PORT` (sirve con `runAsNonRoot`) |
| `sed` sobre `php.ini` en `run.sh` | Variables de entorno leídas directo por PHP (`docker/php/00-pasquino.ini`) |
| logs a archivos | logs de Apache y PHP a stdout/stderr (`kubectl logs`) |
| clave SSH generada dentro de la imagen | sin claves en la imagen |
| xdebug y New Relic | no incluidos (se pueden agregar en una imagen derivada) |

## Variables de entorno

| Variable | Default |
|---|---|
| `PHP_MEMORY_LIMIT` | `256M` |
| `PHP_UPLOAD_MAX_FILESIZE` | `20M` |
| `PHP_POST_MAX_SIZE` | `20M` |
| `PHP_MAX_EXECUTION_TIME` | `60` |
| `PHP_DISPLAY_ERRORS` | `Off` |
| `PHP_ERROR_REPORTING` | `22519` (= `E_ALL & ~E_DEPRECATED & ~E_STRICT & ~E_NOTICE`) |
| `TZ` | `America/Argentina/Buenos_Aires` |
| `APACHE_DOCUMENT_ROOT` | `/var/www/app/public` |
| `APACHE_PORT` | `80` |

`PHP_ERROR_REPORTING` va como número porque PHP no evalúa expresiones con constantes cuando el valor viene de una variable de entorno.

## Construir

```sh
docker build -t asivas/pasquino:3.0 .
docker/probar.sh asivas/pasquino:3.0
```

## Publicar

`.github/workflows/imagen.yml` la construye, la prueba y la publica con cada push a `main` o `feat/pasquino-3-php8`, en
`registry.gitlab.com/asivas/clients/demartino/lucasincclinica/pasquino`, con dos etiquetas: `3.0` y `3.0-<commit>`.

Para publicar una versión se crea una etiqueta de git `v3.x.y` sobre `main`: sale `pasquino:3.x.y`, una sola vez. Es la que conviene
usar en el `Dockerfile` de una app, porque no cambia; `3.0` se mueve con cada cambio en `main`.

```bash
git tag -a v3.0.1 -m "Version 3.0.1" && git push origin v3.0.1
```

Usa un *deploy token* del proyecto `lucasincClinica` de GitLab, con `read_registry` y `write_registry`, guardado en los secretos
`GITLAB_REGISTRY_USER` y `GITLAB_REGISTRY_TOKEN` de este repositorio.

## Usarla en una app

```Dockerfile
FROM asivas/pasquino:3.0

COPY --chown=www-data:www-data . /var/www/app
RUN composer install --no-dev --no-interaction --optimize-autoloader \
 && mkdir -p tmp && chmod u+w tmp
```

Si la app necesita escribir fuera de `/var/www/app/tmp` (sesiones, uploads), montar un volumen ahí en el Deployment.

En el Deployment, exponer el puerto `80`. Si el entorno no deja abrir puertos menores a 1024 sin root (Apache no arranca y muestra
`Permission denied`), definir `APACHE_PORT` con uno mayor, por ejemplo `8080`, y exponer ese. Si se quiere, usar:

```yaml
securityContext:
  runAsNonRoot: true
  runAsUser: 33   # www-data
```
