<?php
/**
 * Se ejecuta antes de cada script (auto_prepend_file, ver 00-pasquino.ini).
 *
 * Desde PHP 8.1 mysqli lanza mysqli_sql_exception ante cualquier error de consulta.
 * ADOdb 5.19 y MDB2, y el código de las apps (econtrol, PAD), esperan que la consulta
 * devuelva false; con excepciones, una consulta fallida termina en HTTP 500.
 * Se vuelve al comportamiento de PHP 7 (errores por valor de retorno).
 */
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}
