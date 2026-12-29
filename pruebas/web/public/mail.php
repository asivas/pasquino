<?php error_reporting(E_ALL & ~E_DEPRECATED & ~2048 & ~E_NOTICE & ~E_WARNING); ini_set('display_errors','1'); ini_set('html_errors','0'); ini_set('log_errors','0');
// Manda un mail con EmailsMod; sendmail está reemplazado por un archivo
require_once 'SistemaFCE/util/Configuracion.class.php'; require_once 'SistemaFCE/entidad/Entidad.class.php'; require_once 'datos/criterio/Criterio.class.php';
Configuracion::initSistema(dirname(__DIR__), array('.','entidades','entidades/daos','auth')); require_once 'SistemaFCE/modulo/EmailsMod.class.php';
$r = $_GET['modo'] == 'completo' ? EmailsMod::enviarMail('ana@prueba.invalid', 'Turno del día', '<h1>Hola</h1><p>Ñandú &amp; <b>cía</b>: su turno es a las <a href="http://x/">10:30</a></p><ul><li>uno</li><li>dos</li></ul>', 'clinica@prueba.invalid', null, 'cc@prueba.invalid', 'bcc@prueba.invalid')
   : EmailsMod::enviarMail('ana@prueba.invalid', 'Simple', '<p>x</p>', 'clinica@prueba.invalid', 'texto propio');
echo is_object($r) ? get_class($r) . ': ' . $r->getMessage() : json_encode($r);
