# Estado

Actualizado 2026-12-28.

- [x] Etapa 0: rama, reglas, herramienta local, imagen construida en 8.3 y 8.4, primera comparación.
- [x] Etapa 1: comparador en `pruebas/`, con 184 casos: criterios, `DaoBase`, `RESTMod`, login, formularios, Smarty,
  PDF, Excel y una aplicación mínima que entra, lista, guarda y exporta. 8.3 y 8.4: 146 iguales y 38 declaradas
  (21 son la inyección SQL).
- [x] Etapa 2: correcciones.
  - [x] Diferencias encontradas por el comparador: PEAR, Smarty, xajax, dompdf (encimaba los párrafos), logs.
  - [x] ADOdb: toda página con usuario logueado se cortaba en PHP 8 al cerrar dos veces la conexión.
  - [x] [Inyección SQL](inyeccion-sql.md) en `Criterio`, `DaoBase` y el orden de los listados.
  - [x] [ADOdb 5.22.12](adodb.md).
  - [x] [Smarty 2.6.33 y 3.1.48](smarty.md).
  - [x] [PHPExcel a PhpSpreadsheet 1.30.9](excel.md), sin cambiar las aplicaciones.
  - [x] Código de apoyo: REST por HTTP, mail, loggers, reportes, armador de SQL y entidades con `extiende`. Se cortaban en
    PHP 8: alta, modificación y consulta de un id inexistente por REST; baja sin id; exportar a Excel una lista vacía.

Sin cubrir: econtrol, PAD y horarios (no se leyeron), las entidades con varias `data-source` y bases que no sean MySQL.

- [x] LiClinica completa en 8.3: [funciona, con cambios en su código](liclinica-php8.md). El comparador suma 7 casos: 191 en total,
  153 iguales y 38 declaradas, en 8.3 y 8.4.
- [x] LiClinica: circuitos en un navegador e integraciones con servicios simulados, iguales a 5.6. Sus cambios están en revisión
  (merge request !210 de su repositorio, en borrador).
- [x] Primer error visto en staging (2026-12-28): buscar un paciente solo por DNI no terminaba nunca. `BaseMod::resaltar()` buscaba
  palabras vacías y en PHP 8 `stripos()` siempre las encuentra. También colgaba todo listado filtrado con un espacio de más.
  La prueba `web-ordenar-mal` tenía anotado el cuelgue como resultado correcto. Comparador: 192 casos, 154 iguales y 38 declaradas.
- [x] Publicación de la imagen: se construye en este repositorio y GitHub la publica en el registro de GitLab de LiClinica
  (`lucasincclinica/pasquino:3.0`). LiClinica solo la descarga y monta su código encima. Ver [`docker/README.md`](../../docker/README.md).
- [ ] Cargar el deploy token en los secretos de GitHub y ver la primera publicación: el workflow todavía no corrió.
- [ ] Que LiClinica adopte esos cambios y la imagen nueva, después de probar con los sistemas reales.

Las etapas 1 y 2 están [verificadas](sdd/verifications/pasquino-3-php8-2026-12-24.md). **Todavía no es para producción:** falta probar
cada aplicación sobre esta versión y resolver la [cola de decisiones](cola-de-decisiones.md).
Lucas no tiene otro trabajo en curso (confirmado por Nahuel el 2026-12-24).
