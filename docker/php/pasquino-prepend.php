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

/*
 * Funciones quitadas en PHP 8 que todavía usan paquetes PEAR sin versión nueva
 * (HTML_QuickForm 3.2.16, Auth 1.6.4). Mismo comportamiento que en PHP 7.
 */
if (!function_exists('get_magic_quotes_gpc')) {
    function get_magic_quotes_gpc()
    {
        return false;
    }
}
if (!function_exists('get_magic_quotes_runtime')) {
    function get_magic_quotes_runtime()
    {
        return false;
    }
}
if (!function_exists('create_function')) {
    /** create_function() de PHP 7 (usaba eval igual que esto); solo para código heredado. */
    function create_function($args, $code)
    {
        return eval('return function (' . $args . ') {' . $code . '};');
    }
}
