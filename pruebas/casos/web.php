<?php
/** La aplicación mínima: entrar, listar, guardar y exportar a Excel, con permisos, filtros y paginado. */
require_once dirname(__DIR__) . '/web.php';
$ini = array(array('GET '), array('GET ')); $ana = array_merge($ini, array(array('POST ', array('username' => 'ana', 'password' => 'ok')))); $leo = array_merge($ini, array(array('POST ', array('username' => 'leo', 'password' => 'ok'))));
$c = array(
    'entrar' => array(array_merge($ini, array(array('POST ', array('username' => 'ana', 'password' => 'mal')), array('POST ', array('username' => "' OR 1=1 -- ", 'password' => 'x')), array('POST ', array('username' => 'ana', 'password' => 'ok')), array('GET '), array('GET ?accion=checkSessionTimeout'), array('GET ?logout=1'), array('GET ')))),
    'permisos' => array(array_merge($leo, array(array('GET ?mod=cosa&accion=alta'), array('GET ?mIt=nueva'), array('GET ?mod=cosa&accion=info'), array('GET ?mod=nada'), array('GET ?mod=cosa&accion=nada')))),
    'publica' => array(array_merge($ini, array(array('GET ?mod=cosa&accion=info'), array('GET ?mIt=ayuda')))),
    'listar' => array(array_merge($ana, array(array('GET ?mod=cosa'), array('GET ?mod=cosa&pag=2'), array('GET ?mod=cosa&sort=cantidad&count=5'), array('GET ?mod=cosa&sort=cantidad&count=5'), array('GET ?mod=cosa&sort=nombre&sortSentido=DESC&count=3&pag=2'), array('GET ?mod=cosa&filtroNombre=' . rawurlencode('ñ 1')), array('GET ?mod=cosa&filtroNombre=nada'), array('GET ?mod=cosa&filtroNombre=' . rawurlencode('ñ ')), array('GET ?mod=cosa&count=0')))),
    'pagina-rara' => array(array_merge($ana, array(array('GET ?mod=cosa&pag=&count=2'), array('GET ?mod=cosa&pag=abc&count=2')))),
    'ordenar-mal' => array(array_merge($ana, array(array('GET ?mod=cosa&count=2&sort=' . rawurlencode('(SELECT 1 FROM nada)')), array('GET ?mod=cosa&count=2&sort=nombre&sortSentido=' . rawurlencode(',(SELECT 1 FROM nada)')), array('GET ?mod=cosa&count=2&sort=' . rawurlencode('cantidad DESC,nombre ASC')), array('GET ?mod=cosa&pag=1&count=' . rawurlencode('1 OFFSET 0 UNION SELECT id,usuario,1,1,1 FROM usuarios')), array('GET ?mod=cosa&filtroNombre=' . rawurlencode("x%' UNION SELECT id,password,1,1,1 FROM usuarios -- ")))), null,
        function ($r) { $o = array(); foreach (array_slice($r, 3) as $k => $v) $o[] = array($k, substr_count($v[1], '<article'), (bool)preg_match("/SQL syntax|doesn't exist|Incorrect usage/", $v[1]), strpos($v[1], '444bcb3a3fcf8389296c49467f27e1d6') !== false); return $o; }),
    'guardar' => array(array_merge($ana, array(array('GET ?mod=cosa&accion=alta'), array('POST ?mod=cosa', array('accion' => 'alta', 'nombre' => 'Nuevo "ñ" <b>', 'cantidad' => '0', 'precio' => '12.50', 'idTipo' => '2')),
        array('POST ?mod=cosa', array('accion' => 'alta', 'nombre' => '', 'cantidad' => 'x')), array('GET ?mod=cosa&accion=modif&id=36'), array('POST ?mod=cosa', array('accion' => 'modif', 'id' => '36', 'nombre' => 'Otro', 'cantidad' => '', 'precio' => '0', 'idTipo' => '')),
        array('GET ?mod=cosa&accion=modif&id=36'), array('GET ?mod=cosa&accion=baja&id=1'), array('GET ?mod=cosa&accion=modif&id=999'))), 'SELECT * FROM cosa WHERE id<4 OR id>34'),
    'excel' => array(array_merge($ana, array(array('GET ?mod=cosa&display=xls'), array('GET ?mod=cosa&display=xls&count=2&title=Lista&sort=precio&sortSentido=DESC')))),
    'borrar' => array(array_merge($ana, array(array('GET ?mod=cosa&accion=baja&id=2'), array('POST ?mod=cosa', array('accion' => 'baja', 'id' => '1')), array('POST ?mod=cosa', array('accion' => 'baja', 'id' => '999')), array('POST ?mod=cosa', array('accion' => 'baja')))), 'SELECT * FROM cosa WHERE id<4'),
    'excel-vacio' => array(array_merge($ana, array(array('GET ?mod=cosa&display=xls&filtroNombre=nada')))),
);
$r = array(); foreach ($c as $k => $v) $r["web-$k"] = function () use ($v) { $o = navegar($v[0], isset($v[1]) ? $v[1] : null); return isset($v[2]) ? $v[2]($o) : $o; }; return $r;
