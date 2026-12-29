# LiClinica completa sobre Pasquino 3

Probada el 2026-12-24 con una copia del código y datos inventados: 5.6 con `devel` contra PHP 8.3 con esta rama, el mismo
pedido a los dos lados. Los cambios quedaron en la rama `feat/pasquino-3-php8` de LiClinica.

**Funciona en 8.3, pero necesita cambios en su código** (101 archivos, casi todos de una línea). Sin ellos no abre ninguna pantalla.

## Resultado, con esos cambios y la imagen final por Apache

| Qué | Pedidos | Igual | Falla en los dos | Distinto |
|---|---|---|---|---|
| Todas las acciones de `config.xml`, con 3 juegos de parámetros | 1083 | 835 | 208 | 40 |
| Formularios enviados | 147 | 139 | 3 | 5 |
| API v1 y v2 | 563 | 446 | 115 | 2 |

- Lo guardado en la base por los formularios y por la API es igual, salvo textos de error de red y claves cifradas al azar.
- "Falla en los dos" son pedidos con parámetros que no corresponden: 5.6 también se corta.
- Lo distinto son horas, orden de filas empatadas (5.6 contra sí mismo también varía), límite de subida de 20 MB y mensajes de
  curl. Cinco pedidos fallan solo en 8 por datos inválidos: un texto donde va un arreglo y claves JWT cortas.
- Informes, factura con QR, Word y RTF: se compararon a la vista o por su texto. Las planillas, celda por celda.

Después se probaron en un navegador los circuitos de turnos, estudios, informes, cobros y planillas, y las integraciones con
servicios simulados: sin diferencias, salvo las claves JWT cortas.

## Cambios que necesita una aplicación

1. **Firmas:** un método que redefine a otro tiene que aceptar lo mismo (113 casos). En PHP 8 la clase no carga.
2. Constructores con el nombre de la clase: pasar a `__construct`. No dan error, simplemente no se ejecutan.
3. `implode($arreglo, ",")` invertido, `ereg`, `$req[clave]` sin comillas, `method_exists(null)`, `$x->a = 1` con `$x` nulo,
   `"" + 0`, `100/count()` con cero elementos, `imagejpeg($i, "")`.
4. Con dompdf 3, indicar `chroot`: si no, **los logos desaparecen sin error**.

El framework absorbió lo que podía: `parent::Clase()` con el nombre viejo, sesión sin `<auths>`, fechas nulas en plantillas,
`pag` vacío y grillas sin columnas.

## Sin probar

PACS, impresoras y celulares reales; emitir en AFIP; mails; otros usuarios y permisos; la cámara; `LiDbUpdater`; PHP 8.4; carga.
