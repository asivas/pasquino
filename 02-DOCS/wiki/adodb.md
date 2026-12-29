# ADOdb 5.22.12

`datos/adodb` es el [original 5.22.12](https://github.com/ADOdb/ADOdb/releases/tag/v5.22.12), sin `tests`, `scripts` ni
`replicate`. Reemplaza al 5.19, que tampoco tenía cambios propios. Los cambios nuestros llevan la marca `PASQUINO`:

- `doNotUseBoundVariables = true` en el driver mysqli. El original usa sentencias preparadas y devuelve los números
  como enteros; así siguen llegando como texto, igual que en 5.6. Los textos van escapados por la conexión.
- Una conexión ya cerrada devuelve `false` en vez de cortar el proceso. `DaoBase` la cierra al destruir cada DAO.
- `dbms="mysqlt"` y `"maxsql"` usan el driver mysqli, igual que `"mysql"`, porque la extensión vieja no existe en PHP 8.

Al actualizar ADOdb: reemplazar la carpeta, volver a poner esas marcas (`grep -rn PASQUINO datos/adodb`) y correr
`pruebas/comparar 8.3 '^ado'`.

`tests/` y `server.php` del 5.19 se sacaron: no se usan, y `server.php` ejecuta el SQL que recibe por HTTP.
