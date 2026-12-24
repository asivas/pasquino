<?php error_reporting(E_ALL & ~E_DEPRECATED & ~2048 & ~E_NOTICE & ~E_WARNING); ini_set('display_errors','1'); ini_set('html_errors','0'); ini_set('log_errors','0');
// Entrada REST: rest.php/cosas/3
require_once 'SistemaFCE/util/Configuracion.class.php'; require_once 'SistemaFCE/entidad/Entidad.class.php'; require_once 'datos/criterio/Criterio.class.php'; require_once 'SistemaFCE/modulo/RESTMod.class.php';
Configuracion::initSistema(dirname(__DIR__), array('.','entidades','entidades/daos','auth')); $m = new RESTMod();
if (!$m->esUriRecurso()) { header('HTTP/1.1 404 Not Found'); die('sin recurso'); }
$m->ejecutar($_REQUEST);
