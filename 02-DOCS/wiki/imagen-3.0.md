# Imagen 3.0: construcción y primera comparación

> Foto del punto de partida. Lo que falla acá ya está corregido: ver [estado](estado.md).

Fecha: 2026-12-24. Base: `ad75d59c`. Referencia: `origin/devel` (`0ccc4421`) en PHP 5.6.

## Construcción

Tal como está en `main`, **no construye**: `pear install -a` instala también las dependencias opcionales, y una
extensión de PECL no compila (`phpize failed`). Con `-o` (solo las obligatorias) construye en 8.3 y 8.4.

Con ese cambio, Apache levanta como `www-data` en 8080 y sirve PHP y los archivos estáticos (probado en 8.3).

## Comparación mínima: 41 casos, 27 iguales y 14 distintos

Los mismos 14 dan distinto en 8.3 y en 8.4. MySQL 5.7 propio, datos inventados.

**Iguales:** búsquedas, filtros, orden y límite, `findById`, `count`, alta, modificación, baja, listado de `RESTMod`,
serialización de entidades y Excel (`.xls` y `.xlsx`, escribir y leer).

| Qué da distinto en PHP 8 | Causa |
|---|---|
| Login (clave correcta e incorrecta) | `MDB2::parseDSN`: `count()` sobre un texto |
| Formularios (`HTML_QuickForm` y `BaseForm`) | `RuleRegistry::singleton()` no es estático |
| Smarty 2 | Usa `preg_replace` con `/e`: devuelve la página **vacía, sin error** |
| Smarty 3.1.4 | Usa `each()` |
| xajax | `xajaxPluginManager::getInstance()` no es estático |
| PDF con FPDF | `in_array()` sobre `null` |
| PDF con dompdf | Toma un aviso de función en desuso como excepción |
| `html2text` (lo usa `EmailsMod`) | `count()` sobre un texto |
| `textfileLogger` | `File::writeLine()` de PEAR no es estático |
| `Log/adodb.php` | `open()` no es compatible con `Log::open(): bool`; además pide el driver `mysql`, que no existe |
| `Criterio::unserialize` con `Between` | Le pasa 2 argumentos a un constructor de 3; en 5.6 era solo un aviso |
| Valor con `?` | Falla en los dos; solo cambia cómo se escapa la comilla en el mensaje |

## Inyección SQL

Reproducida en los dos lados, con una condición inofensiva: por `eq`, por `in` y por el id de `findById`.
Un apellido con comilla (`o'hara`) corta la búsqueda con un error de SQL.

## Sin probar

`BaseMod` completo (una aplicación que entra y navega), permisos, `DbUpdaterBase`, varias bases, escrituras por
`RESTMod`, `PDFReportWriter` y `excelReportWriter`. `php -l` falla en 5 archivos de `datos/`: `adodb-xmlschema`,
`adodb-xmlschema03`, los drivers `sqlite` y `sqlite3`, y `makefont.php`.
