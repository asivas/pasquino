<?php
/** Compara los resultados de los dos lados. uso: comparador.php <dir 5.6> <dir 8.x> [filtro] */
$dif = require __DIR__ . '/diferencias.php';
$leer = function ($d) {
    $r = [];
    foreach (file("$d/.lista", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $c) $r[$c] = normalizar(file_get_contents("$d/$c"));
    return $r;
};
// ADOdb 5.19 arma el mensaje de "Input Array" con htmlspecialchars, que desde PHP 8.1 también escapa la comilla simple.
// También se quitan: ids al azar de QuickForm, límite de subida de cada php.ini, números de línea y la pila de xdebug.
function normalizar($s)
{
    if (strpos($s, 'Input Array does not match')) $s = str_replace('&#039;', "'", $s);
    $s = preg_replace(['/qf_[0-9a-f]{6}/', '~/tmp/t\d+\.tpl~', '/(MAX_FILE_SIZE\\\\?" type=\\\\?"hidden\\\\?" value=\\\\?")\d+/', '/\bline \d+/', '/ Call Stack: .*?(?= \[cod )/s'], ['qf_X', '/tmp/t.tpl', '$1N', 'line N', ''], $s);
    return trim($s);
}
$a = $leer($argv[1]); $b = $leer($argv[2]); $mal = $ok = $decl = 0;
if (!$a || !$b) { echo "Un lado no devolvió ningún caso\n"; exit(2); }
foreach ($a + $b as $c => $_) {
    $x = $a[$c] ?? '(no corrió)'; $y = $b[$c] ?? '(no corrió)';
    if (isset($dif[$c])) {
        if ($y === $dif[$c]['esperado'] && $x !== $y) { $decl++; continue; }
        echo "DECLARADA PERO NO COINCIDE  $c\n   8.x: $y\n"; $mal++; continue;
    }
    if ($x === $y) { $ok++; continue; }
    $mal++; $i = strspn($x ^ $y, "\0"); $d = max(0, $i - 60);
    echo "DISTINTO  $c (desde $i)\n   5.6: ", substr($x, $d, 420), "\n   8.x: ", substr($y, $d, 420), "\n";
}
printf("PHP %s: %d iguales, %d declaradas, %d distintos, de %d\n", PHP_VERSION, $ok, $decl, $mal, count($a + $b));
exit($mal ? 1 : 0);
