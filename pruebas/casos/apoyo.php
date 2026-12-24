<?php
// Código de apoyo: loggers, armador de SQL, reportes, mail, REST por HTTP y entidades que extienden a otra.
function qb($accion, $f) { require_once 'datos/sqlQueryBuilder/mysqlQueryBuilder.class.php'; $q = new mysqlQueryBuilder(); if ($accion) $q->setAction($accion); $f($q); return $q->getSQL(); }
function reporte($w, $nombre) { $w->startReport(3, 0, $nombre); $w->writeRow(); $w->writeHeader('Médico'); $w->writeHeader('Horas', null, 2); $w->writeRow('fila'); $w->writeCell('Ana & <b>cía</b>'); $w->writeCell(12.5, 'http://x/?a=1'); $w->writeCell(0, null, 'st', 2);
    $w->writeRow(); $w->writeGreenCell('8'); $w->writeRedCell('-1', 2); $w->writeCell(str_repeat('texto largo ', 12)); $w->writeCell(null); $w->writeRow(); $w->writeCell('fin'); }
/** Texto y posiciones de un PDF de FPDF, sin comprimir y sin la fecha de creación. */
function pdfPlano($s) { $o = array(); preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $s, $m); foreach ($m[1] as $x) { $t = @gzuncompress($x); $o[] = utf8_encode($t === false ? $x : $t); } return array(substr($s, 0, 8), preg_match_all('~/Type /Page\b(?!s)~', $s, $z), $o); }
function archivos($d) { $o = array(); foreach (glob("$d/*") as $f) $o[preg_replace('/\d{4}-\d\d-\d\d \d\d;\d\d;\d\d/', 'FECHA', basename($f))] = preg_replace('/\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ/', 'HORA', file_get_contents($f)); return $o; }
function herencia() { $d = dao(); $db = $d->getDb(); $db->Execute('CREATE TEMPORARY TABLE cara (id INT PRIMARY KEY, marca VARCHAR(20), cuotas INT) CHARSET=utf8'); $db->Execute("INSERT INTO cara VALUES(2,'ñ',3),(4,'z',0)"); require_once 'DaoCara.class.php'; return new DaoCara(); }
function lc($r) { $o = array(); foreach (is_array($r) ? $r : array($r) as $e) $o[] = $e ? array(get_class($e), $e->getId(), $e->getNombre(), $e->getCantidad(), $e->getMarca(), $e->getCuotas()) : $e; return $o; }
/** Clases de una aplicación que llaman al constructor del framework por su nombre viejo, parent::Clase(). Estado con que quedan. */
function porNombreViejo($clases) {
    $o = array(); $t = sys_get_temp_dir() . '/v' . getmypid();
    foreach ($clases as $c => $x) {
        require_once $x[0]; eval("class Mi$c extends $c { function __construct(\$a) { call_user_func_array(array(\$this, 'parent::$c'), \$a); } }");
        $n = "Mi$c"; $e = (array)new $n($x[1]); ksort($e); // PHP 8.1 cambió el orden de las propiedades heredadas
        $o[$c] = preg_replace('/#\d+/', '#N', str_replace(array($t, "\0"), array('TMP', ' '), print_r($e, true)));
    }
    return $o;
}
$r = array(
    'constructor-viejo' => function () { $d = 'datos/criterio/Restricciones/'; $v = array(); foreach (array('Eq', 'Ne', 'Gt', 'Ge', 'Lt', 'Le', 'Like', 'EqProperty', 'NeProperty', 'GtProperty', 'GeProperty', 'LtProperty', 'LeProperty') as $c) $v[$c] = array("$d$c.class.php", array('nombre', "o'hara"));
        $v['In'] = array($d . 'In.class.php', array('id', array(1, 2))); $v['Between'] = array($d . 'Between.class.php', array('id', 1, 3)); foreach (array('IsNull', 'IsNotNull', 'IsEmpty', 'IsNotEmpty') as $c) $v[$c] = array("$d$c.class.php", array('nota'));
        dao(); $v['AllEq'] = array($d . 'AllEq.class.php', array(array('a' => 1, 'b' => 'x'))); $v['Not'] = array($d . 'Not.class.php', array(Restricciones::eq('id', 1)));
        $v['Criterio'] = array('datos/criterio/Criterio.class.php', array()); $v['Conjuncion'] = array('datos/criterio/Conjuncion.class.php', array(Restricciones::eq('id', 1), Restricciones::isNull('nota'))); $v['Disjuncion'] = array('datos/criterio/Disjuncion.class.php', array(Restricciones::eq('id', 1), Restricciones::isNull('nota')));
        $v['mysqlQueryBuilder'] = array('datos/sqlQueryBuilder/mysqlQueryBuilder.class.php', array()); $v['textfileLogger'] = array('datos/logger/textfileLogger.class.php', array(sys_get_temp_dir() . '/v' . getmypid(), 'caja'));
        $v['excelReportWriter'] = array('datos/reporte/excelReportWriter.class.php', array('/tmp', 'r.xls')); $v['ExcelWriter'] = array('formato/xls/excelWriter.class.php', array());
        return porNombreViejo($v); },
    'constructor-viejo-dao' => function () { dao(); eval('class DaoCosaVieja extends DaoCosa { function __construct() { parent::DaoBase(); } }'); $d = new DaoCosaVieja(); return $d->count(); },
    'sesion-salir-con-registro' => function () { require_once 'datos/ssHandler/ssHandler.class.php'; eval('class SalirAuth { function __call($m, $a) { return true; } } class SalirLog { public $l = array(); function log($m, $t) { $this->l[] = array(preg_replace("/^[-0-9: ]+/", "", utf8_encode($m)), $t); } } class MiSs extends ssHandler { function __construct() {} function IsLoged() { return true; } }');
        session_start(); $s = new MiSs(); $s->auth = new SalirAuth(); $s->logobj = new SalirLog(); $s->usr_label = 'u'; $_SESSION['u'] = 'ana'; $s->LogOut(); return array($s->logobj->l, $_SESSION); },
    'sesion-sin-auths' => function () { require_once 'SistemaFCE/util/Session.class.php'; $s = new Session('una'); $p = new ReflectionProperty('Session', 'auths'); $p->setAccessible(true); $o = array(); foreach ($p->getValue($s) as $k => $a) $o[] = get_class($a); return array($s->sessionName, $o); },
    'logger-sql' => function () { $db = dao()->getDb(); $db->Execute('CREATE TEMPORARY TABLE log (msg VARCHAR(50), fecha VARCHAR(30), tipo VARCHAR(10), modulo VARCHAR(20)) CHARSET=utf8'); require_once 'datos/logger/sqlLogger.class.php';
        $l = new sqlLogger($db, null, 'caja'); $l->log("o'hara ñ", LOG_ERROR); $l->setModulo('otro'); $l->log('', 0); $l->log(null, null); $x = new sqlLogger($db, 'noexiste'); $x->log('z', 1); return $db->GetArray('SELECT msg, tipo, modulo, fecha IS NULL OR fecha<>\'\' FROM log'); },
    'logger-texto' => function () { require_once 'datos/logger/textfileLogger.class.php'; $f = tempnam(sys_get_temp_dir(), 'l'); $l = new textfileLogger($f, 'caja'); $l->log('uno ñ', LOG_WARNING); $l->log(null, null); $l->setModulo('b'); $l->log("dos\ntres", 'x'); $o = file_get_contents($f); unlink($f); return $o; },
    'sql-select' => function () { return array(
        qb(null, function ($q) { $q->addTabla('a', 'x'); $q->addTabla('b'); $q->addFieldValue('x.id'); $q->addFieldValue('n', 3); $q->addOrder('n'); $q->setLimitCount(10); }),
        qb('select', function ($q) { $q->addTabla('a'); $q->addFieldValue('id'); $q->addCond('id=1'); $q->setLimitStart(5); $q->setLimitCount('10'); $q->addOrder('a'); $q->addOrder('b'); }),
        qb('SELECT', function ($q) { $q->addTabla('a'); $q->addFieldValue('id'); $q->addCond('id=1'); $q->addCond('id=2', 'OR'); $q->setLimitStart(5); }),
        qb('SELECT', function ($q) { $q->addTabla('a'); $q->addFieldValue('id'); $q->addOrder('a'); $q->addOrder('b'); $q->rmvOrder('b'); })); },
    'sql-escribir' => function () { return array(
        qb('INSERT', function ($q) { $q->addTabla('a'); $q->addFieldValue('x', 1); $q->addFieldValue('y', null); $q->addFieldValue('z', 'ñ'); }),
        qb('UPDATE', function ($q) { $q->addTabla('a'); $q->addFieldValue('x', 1); $q->addCond('id=1'); }), qb('UPDATE', function ($q) { $q->addTabla('a'); $q->addFieldValue('x', 1); $q->addFieldValue('y', ''); }),
        qb('DELETE', function ($q) { $q->addTabla('a'); $q->addCond('id=1'); })); },
    'sql-borrar-sin-campos' => function () { return qb('DELETE', function ($q) { $q->addTabla('a'); }); },
    'sql-sin-orden' => function () { return qb(null, function ($q) { $q->addTabla('a'); $q->addFieldValue('id'); $q->rmvOrder('b'); }); },
    'sql-sin-tablas' => function () { return qb(null, function ($q) { $q->addFieldValue('1'); }); },
    'sql-sin-campos' => function () { return qb(null, function ($q) { $q->addTabla('a'); }); },
    'reporte-html' => function () { require_once 'datos/reporte/reportWriter.class.php'; ob_start(); $w = new reportWriter(); reporte($w, 'Horas'); $w->writeHeader('x', 'http://y', 2, 3); $w->endReport(); return ob_get_clean(); },
    'reporte-excel' => function () { require_once 'datos/reporte/excelReportWriter.class.php'; $d = sys_get_temp_dir() . '/r' . getmypid(); mkdir($d); $w = new excelReportWriter($d, 'r.xls'); reporte($w, 'Horas'); $w->endReport(false); reporte($w, 'Dos'); $w->endReport(); return array($w->fileNamesList, archivos($d)); },
    'reporte-excel-sin-nombre' => function () { require_once 'datos/reporte/excelReportWriter.class.php'; $d = sys_get_temp_dir() . '/r' . getmypid(); mkdir($d); $w = new excelReportWriter($d, ''); reporte($w, 'Horas'); $w->endReport(); return array_keys(archivos($d)); },
    'reporte-pdf' => function () { require_once 'datos/reporte/PDFReportWriter.class.php'; $d = sys_get_temp_dir() . '/r' . getmypid(); mkdir($d); $w = new PDFReportWriter("$d/", 'r.pdf'); reporte($w, 'Horas'); reporte($w, 'Fuera Por Trabajo'); $w->endReport(); return array_map('pdfPlano', archivos($d)); },
    'reporte-pdf-fuentes' => function () { define('FPDF_FONTPATH', 'formato/pdf/font/'); require_once 'datos/reporte/PDFReportWriter.class.php'; $d = sys_get_temp_dir() . '/r' . getmypid(); mkdir($d); $w = new PDFReportWriter("$d/", 'r.pdf'); reporte($w, 'Horas'); reporte($w, 'Fuera Por Trabajo'); $w->endReport(); return array_map('pdfPlano', archivos($d)); },
    'select-con-nulos' => function () { require_once 'SistemaFCE/modulo/BaseForm.class.php'; $d = dao(); $l = $d->findAll(); $l[] = null; $l[] = false; return array(BaseForm::getArregloSelect($l), BaseForm::getArregloSelect($l, 'elegir', 99, 'Otro', 'getNota'), BaseForm::getArregloSelect(null, false)); },
    'herencia-buscar' => function () { $d = herencia(); return array(lc($d->findAll()), lc($d->findById(2)), $d->findById(1), lc($d->findBy(por(Restricciones::eq('marca', 'ñ')))), $d->count()); },
    'herencia-guardar' => function () { $d = herencia(); $o = array(); $e = $d->findById(2); $e->setMarca('nueva'); $e->setNombre("d'or"); $o[] = $d->save($e); $e->setCuotas(0); $o[] = $d->save($e);
        $n = new Cara(); $n->setId(9); $n->setNombre('nuevo'); $n->setCantidad(1); $n->setMarca('m'); $n->setCuotas(12); $o[] = $d->save($n); $o[] = $d->deletePorId(4); $db = $d->getDb();
        foreach ($o as $k => $x) $o[$k] = is_object($x) ? 'objeto' : $x; return array($o, $db->GetArray('SELECT * FROM cosa'), $db->GetArray('SELECT * FROM cara')); },
    'herencia-sin-id' => function () { $d = herencia(); $n = new Cara(); $n->setNombre('nuevo'); $n->setCantidad(1); $n->setMarca('m'); $s = $d->save($n); return array(is_object($s) ? 'objeto' : $s, $n->getId(), $d->getDb()->GetArray('SELECT * FROM cara')); },
    'dao-guardar-cambios' => function () { $d = dao(); $o = array(); foreach (array(array('setNombre', 0), array('setNombre', ''), array('setNombre', null), array('setNombre', '0.0'), array('setCantidad', ''), array('setCantidad', '5.0'), array('setCantidad', '05'), array('setCantidad', false), array('setPrecio', 2), array('setPrecio', '2,0'), array('setPrecio', 0), array('setNota', 0), array('setNota', null), array('setNota', 'x')) as $c) {
        foreach (array(1, 2, 3) as $id) { $db = $d->getDb(); $db->StartTrans(); $e = $d->findById($id); $f = $c[0]; $e->$f($c[1]); $s = $d->save($e); $o[$f . ' ' . json_encode($c[1])][$id] = array(is_object($s) ? 'objeto' : $s, $db->GetRow("SELECT nombre, cantidad, precio, nota FROM cosa WHERE id=$id")); $db->Execute("UPDATE cosa SET nombre=ELT(id,'ana','beto','0'), cantidad=ELT(id,0,5,7), precio=ELT(id,1.5,2,NULL), nota=ELT(id,NULL,'','x') WHERE id=$id"); $db->CompleteTrans(); } } return $o; },
);
$q = 'SELECT id, nombre, cantidad, precio, id_tipo FROM cosa ORDER BY id'; $u = 'rest.php/cosas';
$http = array(
    'alta' => array(array('GET index.php'), array("POST $u", '{"nombre":"Ñandú","cantidad":3,"precio":"1.5","idTipo":1}'), array("POST $u", '{"nombre":"sin mas"}'), array("GET $u"), array("GET $u/1")),
    'alta-formulario' => array(array('GET index.php'), array("POST $u", array('nombre' => 'form', 'cantidad' => 2))),
    'alta-vacia' => array(array('GET index.php'), array("POST $u", '{}'), array("POST $u", ''), array("POST $u", 'no es json')),
    'modificar' => array(array('GET index.php'), array("PUT $u/1", '{"nombre":"cambiado","cantidad":0}'), array("PUT $u/999", '{"nombre":"nuevo"}'), array("GET $u/1")),
    'borrar' => array(array('GET index.php'), array("DELETE $u/1"), array("DELETE $u/999"), array("DELETE $u"), array("GET $u")),
    'metodo' => array(array('GET index.php'), array("POST $u?createMethod=noexiste", '{"a":1}'), array("PUT $u/1?updateMethod=getOrden", '{"a":1}'), array("OPTIONS $u"), array("PATCH $u/1", '{}'), array('GET rest.php/nada')),
    'leer' => array(array('GET index.php'), array("GET $u?nombre=*a*&sort(-nombre)"), array("GET $u?sort(+cantidad)"), array("GET $u?cantidad=0"), array("GET $u/999"), array('GET rest.php/Tipo'), array('GET rest.php/tipo/1')),
);
foreach ($http as $k => $p) $r["rest-http-$k"] = function () use ($p, $q) { return navegar($p, $q); };
foreach (array('completo', 'simple') as $k) $r["mail-$k"] = function () use ($k) { return navegar(array(array("GET mail.php?modo=$k"))); };
return $r;
