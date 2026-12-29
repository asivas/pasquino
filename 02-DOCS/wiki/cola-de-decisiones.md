# Cola de decisiones

| # | Qué | Quién |
|---|---|---|
| 1 | `auth/econtrolAuth.class.php` tiene credenciales escritas en el código. Conviene rotarlas y sacarlas; puede exigir cambios de configuración en econtrol. | Lucas y Nahuel |
| 2 | Plantillas y código de las aplicaciones: en PHP 8, `0 == ""` y `0 == "texto"` son falsos. `{if $x == ""}` con `$x = 0` cambia de rama sin error. Con lo que llega de la base (textos) no cambia. Propuesta: no emularlo y revisar cada aplicación al migrarla. | Lucas y Nahuel |
| 3 | `Criterio::serialize` pierde el segundo valor de un `Between` (igual que en 5.6): al recuperarlo, el filtro queda sin tope. Se mantuvo el comportamiento. ¿Se corrige? | Nahuel |
| 4 | econtrol, PAD y horarios: revisar que no escapen valores antes de pasarlos a `Restricciones` ni manden funciones en `sort` ([detalle](inyeccion-sql.md)). | Lucas y Nahuel |
| 5 | `uno-a-muchos` en `DaoBase` arma `new Criterio("col = id")`, pero el constructor ignora ese texto: trae todas las filas de la otra tabla. Es así también en 5.6. ¿Se corrige? | Lucas y Nahuel |
| 6 | Plantillas que suman o multiplican un texto vacío (`{$total + $x}` con `$x = ''`): en 5.6 valía 0 y en PHP 8 corta la página. Con `null` o con números no pasa. Propuesta: revisar esas cuentas en cada aplicación al migrarla. | Lucas y Nahuel |
| 7 | econtrol, PAD y horarios: buscar usos de `PHPExcel_*` fuera de lo probado ([detalle](excel.md)). | Lucas y Nahuel |
| 8 | **El alta y la modificación REST genéricas (`RESTMod`) ignoran los datos que reciben**, también en 5.6: el `POST` crea una fila vacía y el `PUT` **deja en blanco la fila existente**, y los dos responden `SUCCESS`. En PHP 8 se cortaban; se repuso lo de 5.6. No afecta a los recursos que definen su propia `alta` o `modificacion`, ni a los que usan `updateMethod`. Propuesta: que guarden lo recibido, o que respondan error. | Lucas y Nahuel |
| 9 | Borrar desde un módulo un id que ya no existe (doble clic en borrar) termina en un error fatal, igual que en 5.6, porque `log()` exige una entidad. ¿Se corrige? | Nahuel |
| 10 | LiClinica necesita cambios en su código para PHP 8 ([detalle](liclinica-php8.md)). Están en revisión en su merge request !210, en borrador: al unirlo deja de funcionar en 5.6. Falta decidir si su próxima versión sale primero en 5.6 o directamente en 8.3. Propuesta: primero en 5.6. | Lucas y Nahuel |
| 11 | php-jwt 7 exige claves de 32 caracteres o más. Las aplicaciones con claves más cortas tienen que cambiarlas junto con sus clientes, o usar la versión 6. | Lucas y Nahuel |
| 12 | `formato/dompdf` es la 0.8.0, con fallas de seguridad conocidas. LiClinica usa la suya, pero otras aplicaciones y la salida PDF de planillas usan esta. Propuesta: subirla a la 3 en una pieza aparte. | Nahuel |
