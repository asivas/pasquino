# CLAUDE.md — Pasquino 3

Framework PHP propio (SistemaFCE). La versión 3 tiene que funcionar en **PHP 8.3** igual que `devel` en
**PHP 5.6**, demostrado con pruebas, y sin la inyección SQL de los filtros. Lo usan LiClinica, econtrol,
PAD y horarios: un cambio de comportamiento acá les llega a todos.

Avance y pendientes: [`02-DOCS/wiki/`](02-DOCS/wiki/index.md). Imagen: [`docker/README.md`](docker/README.md).

## Reglas duras

1. **Todo se hace en `feat/pasquino-3-php8`.** `main` está cerrada: ahí no se edita, commitea ni mergea.
   Tampoco en `devel`, `v2.1` ni `master`; las imágenes 2.1 en uso se actualizan solas desde `v2.1`.
2. **Antes de cada commit**, `git branch --show-current`. Si no es la rama de trabajo, parar.
3. Lo nuevo de `main` se trae con un merge de `origin/main` hacia la rama, nunca al revés. A `main` se llega
   solo por un PR, cuando Nahuel lo pida.
4. **Sin push, PR ni issues**: son de Nahuel. Sin `--no-verify`.
5. **No tocar otros proyectos**: LiClinica y `liclinica-api` son de solo lectura.
6. **No usar `prodcopia-app` ni `prodcopia-db`**: tienen datos reales de pacientes. Las pruebas usan
   contenedores y bases propios, con datos inventados.
7. **Credenciales:** no copiarlas ni mostrarlas. `auth/econtrolAuth.class.php` tiene algunas escritas: se
   avisa que están, sin citar su valor.
8. Si un cambio obliga a modificar las aplicaciones, no se hace: va a
   [`cola-de-decisiones.md`](02-DOCS/wiki/cola-de-decisiones.md) y se sigue con otra pieza.
9. Si tres intentos no resuelven la misma falla, parar y contarlo.

## Entorno

No hay PHP en el host: todo corre en Docker.

| Lado | Imagen | Framework |
|---|---|---|
| Referencia, PHP 5.6 | `asivas/liclinica:deMartino-2.1` (local) | `origin/devel`, montado sobre `/var/pasquino` |
| Nuevo, PHP 8.3 y 8.4 | `pasquino3-local:8.3`, `pasquino3-local:8.4` | esta rama |
| Base | `mysql:5.7.44`, contenedor propio | datos inventados |

- **La imagen 5.6 trae adentro un Pasquino de marzo de 2021, no `devel`.** Si no se monta `devel` encima, se
  compara contra otra versión.
- Construir: `docker build -t pasquino3-local:8.3 .` (para 8.4, `--build-arg PHP_VERSION=8.4`).
- Comparar 5.6 con 8: `pruebas/comparar [8.3|8.4] [filtro]` (~15 s). Sale con 0 solo si no hay diferencias sin
  declarar en `pruebas/diferencias.php`. Los casos están en `pruebas/casos/`; la aplicación mínima, en `pruebas/web/`.
- **La imagen 5.6 trae New Relic activo con el nombre de LiClinica.** Correrla siempre sin salida a internet
  (`--network none` o una red `--internal`), si no las pruebas se mezclan con las métricas de esa cuenta.

## Cómo se trabaja cada pieza

La pieza más chica posible: ver fallar su prueba, corregir, comparar 5.6 con 8.3, meter un error a
propósito para ver que se detecta y sacarlo, correr todo, commitear y anotar en `02-DOCS/wiki/`.

- `devel` en 5.6 es la referencia, rarezas incluidas. Una diferencia solo vale si está documentada con su
  motivo y declarada en el comparador.
- La corrección de la inyección SQL cambia comportamiento **a propósito**: documentada y con tests.
- Que `php -l` pase no prueba nada sobre el comportamiento.

## Mapa del código

| Dónde | Qué |
|---|---|
| `SistemaFCE/` | Núcleo: `dao/DaoBase`, `entidad/`, `modulo/` (`BaseMod`, `RESTMod`, formularios), `util/` (`Configuracion`, `Session`, `DbUpdaterBase`) |
| `datos/criterio/` | `Criterio` y `Restricciones`: arman el `WHERE` |
| `datos/logger`, `datos/debug`, `datos/ssHandler`, `datos/sqlQueryBuilder`, `datos/reporte`, `auth/` | Código propio de apoyo |
| `visual/smarty_compat.php` | Propio: en las plantillas, las funciones de PHP y los índices toleran lo mismo que en 5.6 |
| `datos/adodb` (5.22.12), `visual/smarty` (2.6.33), `visual/smarty3` (3.1.48), `visual/xajax`, `formato/xls` (PhpSpreadsheet 1.30.9 con la API `PHPExcel_*`), `formato/dompdf` | Librerías de terceros incluidas |
| `docker/php/` | `patch-pear-php8.php` adapta PEAR al construir; `pasquino-prepend.php` corre antes de cada script |

## Para no llevarse sorpresas

- **Inyección SQL:** los valores se escapan en `Restriccion::literal()`. Una `Restriccion` nueva que arme SQL tiene
  que usarla. `Restricciones::in` con un texto lo toma como SQL (subconsulta); con un arreglo, escapa.
  Detalle en [`inyeccion-sql.md`](02-DOCS/wiki/inyeccion-sql.md).
- `DaoBase` hace `die()` con el error y el SQL completo si una consulta falla: en una prueba corta el proceso.
- `Entidad::$relacCache` y las conexiones de `DaoBase` son estáticas: cada caso tiene que simular un
  request nuevo.
- El prepend apaga las excepciones de mysqli. Una prueba que no lo cargue se comporta distinto que la imagen.
- PHP 8 cambió `==` entre número y texto (`0 == ""` ya no es verdadero): puede cambiar resultados sin error.
- **Hay archivos que no son UTF-8** (varias `Restricciones`, `datos/logger`, `mysqlQueryBuilder`,
  `feedcreator`). No convertirlos de paso: cambia los textos que ven las aplicaciones.

## Git

- Commits: `<type>(<scope>): <descripción en inglés, imperativo>`, uno por paso lógico y con todo en verde.
  Sin emoji y sin trailers de atribución.
- `.rsc/`, `.claude/` y `01-TOOLS/` son herramienta local, fuera de git por `.git/info/exclude`. Al correr
  `rsc` (siempre `@ericrisco/rsc@4.1.0`), restaurar `.gitignore` y borrar `.git/hooks/post-merge`.
- La rama ya está decidida: no preguntar por ella en cada cambio, aunque la herramienta lo sugiera.
- Este clon no tiene identidad de git: usar `git -c user.name=… -c user.email=… commit` con la laboral de
  Nahuel (la de los commits de `lucasincClinica`).
