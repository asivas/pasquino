<?php
/**
 * Adapta a PHP 8 paquetes PEAR que no tienen versión nueva (Auth 1.6.4, HTML_QuickForm 3.2.16, HTML_Common...).
 * Se corre una vez en la construcción de la imagen, después de `pear install`.
 *
 *   php patch-pear-php8.php /usr/local/lib/php Auth.php Auth HTML
 *
 * Qué cambia:
 *  - `=& new` (error de sintaxis desde PHP 7) pasa a `= new`.
 *  - Acceso a offsets con llaves (`$str{0}`, error desde PHP 8) pasa a corchetes.
 *  - Constructores estilo PHP 4 (método con el nombre de la clase): pasan a llamarse __construct y se deja
 *    un método con el nombre viejo que llama a self::__construct(), para que sigan andando las llamadas
 *    `parent::NombreClase(...)` de las subclases y de las apps.
 */

if ($argc < 3) {
    fwrite(STDERR, "uso: php patch-pear-php8.php <dir-pear> <archivo-o-dir> [...]\n");
    exit(1);
}

$base = rtrim($argv[1], '/');
$files = [];
foreach (array_slice($argv, 2) as $rel) {
    $path = "$base/$rel";
    if (is_file($path)) {
        $files[] = $path;
    } elseif (is_dir($path)) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)) as $f) {
            if (substr($f, -4) === '.php') {
                $files[] = (string) $f;
            }
        }
    }
}

/** Devuelve [nombreClase => línea del constructor PHP 4] de un archivo. */
function php4Constructors(string $src): array
{
    $t = token_get_all($src);
    $n = count($t);
    $out = [];
    $cls = null;
    $depth = 0;
    $clsDepth = -1;
    $methods = [];
    for ($i = 0; $i < $n; $i++) {
        $x = $t[$i];
        if (is_array($x) && $x[0] === T_CLASS) {
            for ($j = $i + 1; $j < $n; $j++) {
                if (is_array($t[$j]) && $t[$j][0] === T_STRING) {
                    $cls = $t[$j][1];
                    break;
                }
            }
            $clsDepth = $depth;
            $methods = [];
        } elseif ($x === '{' || (is_array($x) && in_array($x[0], [T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES], true))) {
            $depth++;
        } elseif ($x === '}') {
            $depth--;
            if ($cls !== null && $depth === $clsDepth) {
                if (isset($methods[strtolower($cls)]) && !isset($methods['__construct'])) {
                    $out[$cls] = $methods[strtolower($cls)];
                }
                $cls = null;
                $clsDepth = -1;
            }
        } elseif ($cls !== null && is_array($x) && $x[0] === T_FUNCTION && $depth === $clsDepth + 1) {
            for ($j = $i + 1; $j < $n; $j++) {
                if (is_array($t[$j]) && $t[$j][0] === T_STRING) {
                    $methods[strtolower($t[$j][1])] = $t[$j][2];
                    break;
                }
                if ($t[$j] === '(') {
                    break;
                }
            }
        }
    }
    return $out;
}

$changed = 0;
foreach ($files as $file) {
    $orig = file_get_contents($file);
    $src = preg_replace('/=\s*&\s*new\b/', '= new', $orig);
    $src = preg_replace('/(\$\w+(?:->\w+|\[[^\]\n]+\])*)\{(\$?\w+(?:\s*[-+]\s*\d+)?)\}/', '$1[$2]', $src);

    // token_get_all necesita código que parsee: se analiza ya sin los `=& new`
    $ctors = @php4Constructors($src);
    if ($ctors) {
        $lines = explode("\n", $src);
        foreach ($ctors as $cls => $line) {
            $idx = $line - 1;
            $re = '/function(\s+)(&\s*)?' . preg_quote($cls, '/') . '(\s*)\(/i';
            if (!preg_match($re, $lines[$idx])) {
                fwrite(STDERR, "aviso: no encontré el constructor de $cls en $file:$line\n");
                continue;
            }
            $indent = preg_match('/^(\s*)/', $lines[$idx], $m) ? $m[1] : '';
            $lines[$idx] = preg_replace($re, 'function$1__construct$3(', $lines[$idx], 1);
            // alias con el nombre viejo, antes del constructor
            $alias = "{$indent}/** Alias PHP 4 (agregado por patch-pear-php8.php) */\n"
                . "{$indent}function {$cls}(...\$args) { return self::__construct(...\$args); }\n";
            $lines[$idx] = $alias . $lines[$idx];
        }
        $src = implode("\n", $lines);
    }

    if ($src !== $orig) {
        file_put_contents($file, $src);
        $changed++;
    }
}

fwrite(STDERR, "patch-pear-php8: $changed archivos modificados\n");
