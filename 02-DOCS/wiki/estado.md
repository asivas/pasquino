# Estado

Actualizado 2026-12-24.

- [x] Etapa 0: rama, reglas, herramienta local, imagen construida en 8.3 y 8.4, primera comparación.
- [x] Etapa 1: comparador en `pruebas/`, con 183 casos: criterios, `DaoBase`, `RESTMod`, login, formularios, Smarty,
  PDF, Excel y una aplicación mínima que entra, lista, guarda y exporta. 8.3 y 8.4: 146 iguales y 37 declaradas
  (21 son la inyección SQL).
- [ ] Etapa 2: correcciones.
  - [x] Diferencias encontradas por el comparador: PEAR, Smarty, xajax, dompdf (encimaba los párrafos), logs.
  - [x] ADOdb: toda página con usuario logueado se cortaba en PHP 8 al cerrar dos veces la conexión.
  - [x] [Inyección SQL](inyeccion-sql.md) en `Criterio`, `DaoBase` y el orden de los listados.
  - [x] [ADOdb 5.22.12](adodb.md).
  - [x] [Smarty 2.6.33 y 3.1.48](smarty.md).
  - [x] [PHPExcel a PhpSpreadsheet 1.30.9](excel.md), sin cambiar las aplicaciones.
  - [x] Código de apoyo: REST por HTTP, mail, loggers, reportes, armador de SQL y entidades con `extiende`. Se cortaban en
    PHP 8: alta, modificación y consulta de un id inexistente por REST; baja sin id; exportar a Excel una lista vacía.

Sin cubrir: econtrol, PAD y horarios (no se leyeron), las entidades con varias `data-source`, bases que no sean MySQL y
la aplicación LiClinica completa corriendo sobre esta versión.

Pasquino 3 **no está listo** para PHP 8: ver [imagen-3.0.md](imagen-3.0.md).
Lucas no tiene otro trabajo en curso (confirmado por Nahuel el 2026-12-24).
