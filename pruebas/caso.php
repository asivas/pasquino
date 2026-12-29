<?php
/**
 * Ejecuta un caso y escribe su resultado. Tiene que andar igual en PHP 5.6 y en PHP 8.
 *   php caso.php --lista        nombres de todos los casos
 *   php caso.php <nombre>       JSON del resultado, o "CORTE: ..." si el proceso termina antes
 */
$_SERVER['SERVER_SIGNATURE'] = ''; $_SERVER['REQUEST_URI'] = '/'; $_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1'; $_SERVER['SERVER_PORT'] = 80; $_SERVER['SERVER_NAME'] = 'prueba'; $_SERVER['PHP_SELF'] = '/index.php';
error_reporting(getenv('AVISOS') ? -1 : E_ALL & ~E_DEPRECATED & ~2048 & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', '1'); ini_set('log_errors', '0'); ini_set('html_errors', '0'); ini_set('xdebug.max_nesting_level', '1000');
define('APP', '/app');

$CASOS = array();
foreach (glob(__DIR__ . '/casos/*.php') as $f) $CASOS += require $f;
if ($argv[1] == '--lista') { echo implode("\n", array_keys($CASOS)), "\n"; exit; }

ob_start();
register_shutdown_function(function () {
    if (defined('FIN')) return;
    $o = ''; while (ob_get_level()) $o = ob_get_clean() . $o;
    echo 'CORTE: ' . substr(trim(preg_replace('/\s+/', ' ', $o)), 0, 600);
});

require_once 'SistemaFCE/util/Configuracion.class.php';
require_once 'SistemaFCE/entidad/Entidad.class.php';
require_once 'datos/criterio/Criterio.class.php';
Configuracion::setSystemRootDir(APP);
foreach (Configuracion::getConfigXML()->{'data-sources'}->{'data-source'} as $ds) $ds['db-name'] = getenv('BASE');
set_include_path(get_include_path() . ':' . APP . ':' . APP . '/entidades:' . APP . '/entidades/daos');
spl_autoload_register('Configuracion::autoload_entidad');
require __DIR__ . '/ayudas.php';

try { $r = call_user_func($CASOS[$argv[1]]); }
catch (Exception $e) { $r = 'EXCEPCION ' . get_class($e) . ': ' . $e->getMessage(); }
$o = ''; while (ob_get_level()) $o = ob_get_clean() . $o;
define('FIN', 1);
$j = json_encode($r, 64 | 256); // barras y unicode sin escapar
echo $j === false ? 'JSON INVALIDO ' . bin2hex(serialize($r)) : $j, $o !== '' ? ' SALIDA:' . $o : '';
