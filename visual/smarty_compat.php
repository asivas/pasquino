<?php
/**
 * Funciones de PHP llamadas desde plantillas de Smarty 2 y 3 ({$x|number_format:2}, {if count($x)}).
 *
 * Hasta PHP 7 un argumento de tipo inválido daba un aviso y null, y la página seguía. Desde PHP 8 lanza TypeError
 * y corta la página: por ejemplo number_format('') o count(null). Acá se devuelve lo mismo que antes.
 * Lo llaman las plantillas compiladas; ver las marcas PASQUINO en visual/smarty y visual/smarty3.
 */

/** Dice si una función se puede llamar a través de smarty_compat(): propia de PHP y sin argumentos por referencia. */
function smarty_compat_acepta($funcion)
{
    static $cache = array();
    $f = strtolower($funcion);
    if (!isset($cache[$f])) {
        $cache[$f] = function_exists($f) && !in_array($f, array('compact', 'extract', 'get_defined_vars', 'func_get_args', 'func_get_arg', 'func_num_args'));
        if ($cache[$f]) {
            $r = new ReflectionFunction($f);
            $cache[$f] = $r->isInternal();
            foreach ($r->getParameters() as $p) if ($p->isPassedByReference()) $cache[$f] = false;
        }
    }
    return $cache[$f];
}

function smarty_compat($funcion)
{
    $a = array_slice(func_get_args(), 1);
    $f = strtolower($funcion);
    if ($f === 'count' || $f === 'sizeof') {
        if (count($a) && !is_array($a[0]) && !($a[0] instanceof Countable)) return $a[0] === null ? 0 : 1;
    } elseif ($f === 'implode' || $f === 'join') {
        // implode($arreglo, $separador), que es como queda {$lista|implode:'-'}, no existe más desde PHP 8
        if (count($a) == 2 && is_array($a[0]) && !is_array($a[1])) $a = array((string)$a[1], $a[0]);
    } elseif (in_array($f, array('round', 'ceil', 'floor', 'abs'))) {
        if (isset($a[0]) && is_string($a[0]) && !is_numeric($a[0])) $a[0] = (float)$a[0];
    } elseif ($f === 'number_format') {
        // '2026-12-24' o '1.5x' se tomaban por el número del principio; 'abc' y '' daban null
        if (isset($a[0]) && is_string($a[0]) && !is_numeric($a[0]) && preg_match('/^\s*[-+]?(\d|\.\d)/', $a[0])) $a[0] = (float)$a[0];
    } elseif (in_array($f, array('date', 'gmdate', 'strftime', 'gmstrftime', 'idate', 'getdate', 'localtime'))) {
        // Hasta PHP 7 null era 0 (1970) y '2026-07-16' se tomaba por 2026; desde PHP 8 null es la hora actual y lo otro, un error
        $i = $f === 'getdate' || $f === 'localtime' ? 0 : 1;
        if (array_key_exists($i, $a)) {
            if ($a[$i] === null) $a[$i] = 0;
            elseif (is_string($a[$i]) && !is_numeric($a[$i]) && preg_match('/^\s*[-+]?\d/', $a[$i])) $a[$i] = (int)$a[$i];
            elseif (is_string($a[$i]) && !is_numeric($a[$i])) return false;
        }
    }
    try {
        return call_user_func_array($f, $a);
    } catch (Error $e) {
        // solo el rechazo de los argumentos de esta función; un error de adentro de un callback sigue su curso
        $t = $e->getTrace();
        if (!isset($t[0]['function']) || $t[0]['function'] !== $f) throw $e;
        if ($e instanceof TypeError) return null;
        if ($e instanceof ValueError) return false;
        throw $e;
    }
}

// Smarty 2 necesita un nombre de función por modificador
function smarty_compat_count($v) { return smarty_compat('count', $v); }
function smarty_compat_sizeof($v) { return smarty_compat('count', $v); }
function smarty_compat_implode($a, $b = '') { return smarty_compat('implode', $a, $b); }
function smarty_compat_join($a, $b = '') { return smarty_compat('implode', $a, $b); }
function smarty_compat_number_format($n, $d = 0, $p = '.', $m = ',') { return smarty_compat('number_format', $n, $d, $p, $m); }
function smarty_compat_round($n, $d = 0) { return smarty_compat('round', $n, $d); }
function smarty_compat_in_array($v, $a, $e = false) { return smarty_compat('in_array', $v, $a, $e); }

/** $valor['a']['b'], leído como hasta PHP 7: sobre un texto, un índice con nombre da el primer carácter ('' si está vacío). */
function smarty_compat_indice($valor)
{
    foreach (array_slice(func_get_args(), 1) as $i) {
        if (is_array($valor)) $valor = isset($valor[$i]) ? $valor[$i] : null;
        elseif (is_string($valor)) $valor = (string)substr($valor, (int)$i, 1);
        elseif (is_object($valor)) $valor = $valor[$i];
        else return null;
    }
    return $valor;
}

/**
 * Código compilado de {$a.b} o {if $a.b}: lee los índices con smarty_compat_indice(). Si $a es un texto (por ejemplo ''),
 * desde PHP 8 leer ''['b'] corta la página. No toca lo que PHP exige que sea una variable: isset(), asignaciones y
 * argumentos por referencia.
 */
function smarty_compat_indices($codigo)
{
    if (!is_string($codigo)) return $codigo;
    $var = '(\$(?:_smarty_tpl->tpl_vars\[\'\w+\'\]->value|this->_tpl_vars\[\'\w+\'\]))((?:\[\'\w+\'\])+)';
    if (!preg_match("/$var/", $codigo)) return $codigo;
    if (preg_match('/(->|::)\s*(?!_run_mod_handler)\w+\s*\(/', $codigo)) return $codigo; // un método puede recibir por referencia
    preg_match_all('/\b([a-zA-Z_]\w*)\s*\(/', $codigo, $m);
    foreach (array_unique($m[1]) as $f) {
        if (!function_exists($f)) continue;
        $r = new ReflectionFunction($f);
        foreach ($r->getParameters() as $p) if ($p->isPassedByReference()) return $codigo;
    }
    preg_match_all("/$var(?![\\w'\\[]|\\s*(?:->|=(?!=)|\\+\\+|--|[-+*\\/.%]=))/", $codigo, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
    foreach (array_reverse($m) as $x) {
        // dentro de isset($a[...]) lo que va entre corchetes sí puede ser una expresión
        if (preg_match('/((isset|empty)\s*\(([^()\[\]]|\[[^\[\]]*\])*|\+\+|--|&)\s*$/', substr($codigo, 0, $x[0][1]))) continue;
        $codigo = substr_replace($codigo, 'smarty_compat_indice(' . $x[1][0] . ', ' . str_replace("']['", "', '", substr($x[2][0], 1, -1)) . ')', $x[0][1], strlen($x[0][0]));
    }
    return $codigo;
}
