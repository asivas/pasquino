<?php
/**
 * Levanta la aplicación mínima (web/) con el servidor de PHP y su propia base, y recorre $pasos como un navegador
 * (guarda las cookies, no sigue los redirect). Paso: array('GET url'), array('POST url', array(campos)) o array('PUT url', 'json').
 * La base queda en el MySQL del comparador, que es efímero.
 */
function navegar($pasos, $consulta = null) {
    $n = getmypid(); $dir = "/tmp/web$n"; $base = getenv('BASE') . "_$n"; $port = 20000 + $n % 20000;
    exec('cp -r ' . __DIR__ . "/web $dir && mkdir -p $dir/tmp/skins/templates_c $dir/tmp/skins/cache");
    $c = "$dir/conf/config.xml"; file_put_contents($c, str_replace('"BASE"', "\"$base\"", file_get_contents($c)));
    $m = new mysqli('base', 'root', 'prueba'); $m->query("CREATE DATABASE $base CHARSET utf8"); $m->select_db($base); $m->set_charset('utf8');
    foreach (array('CREATE TABLE prop(k VARCHAR(30) PRIMARY KEY, v VARCHAR(30))', 'CREATE TABLE usuarios(id INT PRIMARY KEY, usuario VARCHAR(20), password VARCHAR(50), nombre VARCHAR(20), apellido VARCHAR(20), permisos TEXT) CHARSET=utf8',
        "INSERT INTO usuarios VALUES(7,'ana',MD5('ok'),'Ana','Ñandú','editar\nborrar'),(8,'leo',MD5('ok'),'Leo','Paz','')") as $q) $m->query($q);
    $p = proc_open("exec php -d newrelic.enabled=0 -d sendmail_path='tee -a $dir/mail' -S 127.0.0.1:$port -t $dir/public", array(1 => array('file', "$dir/out", 'w'), 2 => array('file', "$dir/err", 'w')), $x);
    for ($i = 0; $i < 100 && !($s = @fsockopen('127.0.0.1', $port)); $i++) usleep(50000);
    $cookies = array(); $r = array();
    foreach ($pasos as $k => $paso) {
        list($met, $url) = explode(' ', $paso[0], 2); $h = "Connection: close\r\n"; $b = '';
        if (isset($paso[1])) { $b = is_string($paso[1]) ? $paso[1] : http_build_query($paso[1]); $h .= 'Content-Type: ' . (is_string($paso[1]) ? 'application/json' : 'application/x-www-form-urlencoded') . "\r\nContent-Length: " . strlen($b) . "\r\n"; }
        if ($cookies) $h .= 'Cookie: ' . http_build_query($cookies, '', '; ') . "\r\n";
        $t = file_get_contents("http://127.0.0.1:$port/$url", false, stream_context_create(array('http' => array('method' => $met, 'header' => $h, 'content' => $b, 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 20))));
        $cab = array(); foreach ($http_response_header as $l) {
            if (preg_match('/^Set-Cookie: ([^=]+)=([^;]*)/i', $l, $z)) $cookies[$z[1]] = urldecode($z[2]);
            elseif (preg_match('/^(HTTP|Location|Content-Type|Content-Disposition|Content-Range|Access-Control)/i', $l)) $cab[] = preg_replace('#^http/1..#', 'http', strtolower($l)); // la versión del protocolo la elige el cliente de cada PHP
        }
        if (substr($t, 0, 2) == 'PK') { file_put_contents("$dir/x.xlsx", $t); $t = planilla("$dir/x.xlsx"); }
        else $t = trim(preg_replace('/\s+/', ' ', mb_check_encoding($t, 'UTF-8') ? $t : '(no es UTF-8) ' . utf8_encode($t)));
        $r["$k " . $paso[0]] = array(str_replace(":$port", ':P', $cab), is_string($t) ? str_replace(array(":$port", $dir, $base), array(':P', 'DIR', 'DB'), $t) : $t);
    }
    if (is_file("$dir/mail")) $r['mail'] = preg_replace(array('/=_[0-9a-f]{20,}/', '/^X-PHP-Originating-Script:.*\R/mi', '/\r/'), array('=_LIMITE', '', ''), file_get_contents("$dir/mail"));
    if ($consulta) { $r['base'] = array(); $q = $m->query($consulta); while ($f = $q->fetch_row()) $r['base'][] = $f; }
    proc_terminate($p); return $r;
}
/** Contenido de la primera hoja, leído del archivo y no con la librería que lo escribió. */
function planilla($f) {
    $z = new ZipArchive(); $z->open($f); $s = array(); $x = simplexml_load_string($z->getFromName('xl/sharedStrings.xml'));
    foreach ($x->si as $i) $s[] = isset($i->t) ? (string)$i->t : implode('', array_map('strval', $i->xpath('.//*[local-name()="t"]')));
    $h = simplexml_load_string($z->getFromName('xl/worksheets/sheet1.xml')); $st = simplexml_load_string($z->getFromName('xl/styles.xml')); $r = array();
    foreach ($h->sheetData->row as $fila) foreach ($fila->c as $c) { $xf = $st->cellXfs->xf[(int)$c['s']]; $b = $st->fonts->font[(int)$xf['fontId']]->b; $neg = isset($b[0]) && !in_array((string)$b['val'], array('0', 'false'), true);
        if (isset($c->v)) $r[(string)$c['r']] = array((string)$c['t'], (string)$c['t'] == 's' ? $s[(int)$c->v] : (is_numeric((string)$c->v) ? (string)(float)$c->v : (string)$c->v), $neg); }
    $w = simplexml_load_string($z->getFromName('xl/workbook.xml')); $k = array(); if (isset($h->cols)) foreach ($h->cols->col as $c) $k[] = $c['min'] . '-' . $c['max'] . ($c['bestFit'] ? ' auto' : '');
    return array((string)$w->sheets->sheet[0]['name'], $r, $k);
}
