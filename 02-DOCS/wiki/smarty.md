# Smarty 2.6.33 y 3.1.48

Son los últimos de cada serie, los que siguen andando en PHP 8. Reemplazan al 2.6.16 y al 3.1.4. Se conservaron los
plugins propios: `resaltar` y `plauralize` (3), `resaltar`, `printpre` y `tidyrepairhtml` (2).

## Cambios nuestros

Llevan la marca `PASQUINO`. La mayoría llama a `visual/smarty_compat.php`:

- **Funciones de PHP en plantillas.** `{$x|number_format:2}` con `$x = ''` o `{$x|@count}` con `null` cortan la página en
  PHP 8. Ahora dan lo mismo que en 5.6. Smarty 2 lo cubre solo para `count`, `sizeof`, `implode`, `join`,
  `number_format`, `round` e `in_array`.
- **Índices sobre un texto.** `{$error.campo}` con `$error = ''` daba vacío en 5.6 y corta la página en PHP 8. Se lee con
  la regla vieja. No cubre índices variables (`{$a.$k.b}`) ni expresiones que llaman a un método o pasan algo por
  referencia: si ahí llega un texto en vez de un arreglo, la página se corta.
- **`date_format`** conserva su regla: `"0"` es hoy y `0000-00-00` se muestra.
- **Texto que no es UTF-8:** `replace` lanzaba una excepción, `wordwrap` lo borraba y `spacify` cortaba la página.
- `BaseMod` leía la versión de Smarty con el formato viejo (`Smarty 3.1.4`); ahora acepta los dos.

## Qué se probó

- `pruebas/comparar 8.3 smarty`: incluye 36 modificadores contra 15 valores raros, en las dos versiones.
- Las 200 plantillas de LiClinica, en solo lectura: compilan todas. Además se renderizaron con datos inventados de tres
  formas (600 salidas). **En 204 la propia 5.6 se corta con esos datos, así que ahí no hay comparación.** Hace falta
  probarlas en LiClinica con una base de prueba.

## Qué sigue distinto

- Cuentas con texto vacío, como `{$total + $x}` con `$x = ''`, cortan la página en PHP 8 ([cola, 6](cola-de-decisiones.md)).
- Comparaciones entre número y texto ([cola, 2](cola-de-decisiones.md)).
- `html_options` escapa `<` y `>` en el texto de cada opción; `html_table` de Smarty 2 escribe `<tbody>`; `{include}` no
  agrega un salto de línea de más; cambia el texto de algunos errores.

Hay que vaciar la carpeta de plantillas compiladas al instalar esta versión.
