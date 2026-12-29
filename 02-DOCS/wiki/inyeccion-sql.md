# Inyección SQL en los filtros

Corregida el 2026-12-24. Cambia el comportamiento **a propósito** respecto de `devel`.

## Qué pasaba

`findBy` creía parametrizar, pero sin `baseFindBySQL` los valores iban entre comillas sin escapar. `count`,
`deleteBy`, `deletePorId`, `save` e `In` tampoco escapaban. Un id armado a mano en `deletePorId` vaciaba la tabla.

## Qué se hizo

- El valor se escapa donde se arma el SQL: `Restriccion::literal()`. Cubre todos los caminos de `DaoBase` y también
  a las aplicaciones que llaman a `getCondicion()` directo.
- Ya no se usan parámetros `?` en `findBy`: con un `?` en un valor, o con más de 26 valores, la consulta se rompía.
- `LIMIT` y `OFFSET` se convierten a entero.
- `BaseMod::getOrder` acepta solo columnas separadas por coma, con `ASC` o `DESC`. Otra cosa se ignora y queda el
  orden por defecto.

## Qué cambia para una aplicación

- Buscar `o'hara` o un texto con `?` o `\` ahora funciona.
- Si escapa el valor **antes** de pasarlo a una `Restriccion`, queda escapado dos veces. En LiClinica no se encontró
  ningún caso; econtrol, PAD y horarios no están en esta compu y falta revisarlos.
- Si manda una función en `sort` (`FIELD(...)`), se ignora. En LiClinica no hay casos.

## Qué sigue siendo SQL directo

Son decisiones de la aplicación y nunca deben recibir datos del request:

- `Restricciones::in($col, 'texto')`: el texto es una subconsulta, y LiClinica lo usa así. Un arreglo sí se escapa.
- El nombre de la propiedad en cualquier `Restriccion`, y los textos agregados con `$criterio->add('...')`.
- `$order` y `$group` de `findBy`, cuando la aplicación los arma sin pasar por `getOrder`.
- `Mdb2IdAuth::getUserId` arma su consulta con el usuario ya autenticado, sin escapar. No es un filtro: quedó igual.

Pruebas: `pruebas/casos/inyeccion.php` y `web-ordenar-mal`.
