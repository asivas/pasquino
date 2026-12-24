# Cola de decisiones

| # | Qué | Quién |
|---|---|---|
| 1 | `auth/econtrolAuth.class.php` tiene credenciales escritas en el código. Conviene rotarlas y sacarlas; puede exigir cambios de configuración en econtrol. | Lucas y Nahuel |
| 2 | Plantillas y código de las aplicaciones: en PHP 8, `0 == ""` y `0 == "texto"` son falsos. `{if $x == ""}` con `$x = 0` cambia de rama sin error. Con lo que llega de la base (textos) no cambia. Propuesta: no emularlo y revisar cada aplicación al migrarla. | Lucas y Nahuel |
| 3 | `Criterio::serialize` pierde el segundo valor de un `Between` (igual que en 5.6): al recuperarlo, el filtro queda sin tope. Se mantuvo el comportamiento. ¿Se corrige? | Nahuel |
