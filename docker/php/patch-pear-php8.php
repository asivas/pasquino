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
 *  - Métodos que se llaman como Clase::metodo() sin ser estáticos (error desde PHP 8): los de $estaticos pasan
 *    a `static`. Ninguno usa $this; si una versión nueva del paquete lo usara, la construcción falla.
 *  - $reemplazos: cambios puntuales. Si el texto a cambiar no aparece, la construcción falla.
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

$estaticos = [
    'File.php' => ['_File', '_getFilePointer', 'readAll', 'read', 'write', 'readChar', 'writeChar', 'readLine', 'writeLine',
        'rewind', 'closeAll', 'close', 'unlock', 'stripTrailingSeparators', 'stripLeadingSeparators', 'buildPath',
        'skipRoot', 'getTempDir', 'getTempFile', 'isAbsolute', 'relativePath', 'realpath'],
    'File/Util.php' => ['buildPath', 'skipRoot', 'tmpDir', 'tmpFile', 'isAbsolute', 'relativePath', 'realpath', 'pathInRoot',
        'listDir', 'sortFiles', 'switchExt'],
    'HTML/QuickForm.php' => ['registerRule', 'arrayMerge', 'errorMessage', 'isError', 'registerElementType', 'isTypeRegistered',
        'getRegisteredTypes'],
    'HTML/QuickForm/RuleRegistry.php' => ['singleton'],
    'HTML/QuickForm/utils.php' => ['pathGet', 'pathIsset', 'pathSet', 'recursiveValue', 'recursiveBuild', 'recursiveIsset'],
    'HTML/QuickForm/file.php' => ['_ruleIsUploadedFile'],
    'Auth/Frontend/Html.php' => ['render'],
    'Mail/mimeDecode.php' => ['getMimeNumbers', '_getXML', '_getXML_helper'],
];
$reemplazos = [
    // PHP 8 no deja asignar un texto vacío a una posición: se saca el último carácter, que era la intención
    'File/CSV.php' => [['$buff{strlen($buff) - 1} = \'\';', '$buff = substr($buff, 0, -1);']],
    // sin archivos bloqueados $locks es null
    'File.php' => [['$c = count($locks);', '$c = count((array) $locks);']],
    // $dsn es un texto: count() daba 1 hasta PHP 7 y corta en PHP 8
    'MDB2.php' => [['if (!count($dsn)) {', 'if (!count((array) $dsn)) {']],
];

/** Pasa a static los métodos dados; falla si alguno no está o si usa $this. */
function hacerEstaticos(string $src, array $metodos, string $file): string
{
    foreach ($metodos as $met) {
        $re = '/^([ \t]*(?:(?:public|protected|private)\s+)?)(static\s+)?function(\s+&?\s*' . $met . '\s*\()/mi';
        if (preg_match_all($re, $src, $m, PREG_OFFSET_CAPTURE) !== 1) {
            fwrite(STDERR, "error: no encontré una única definición de $met en $file\n");
            exit(1);
        }
        if ($m[2][0][0] !== '') {
            continue;
        }
        $ini = $m[0][0][1];
        $fin = preg_match('/^[ \t]*(?:(?:public|protected|private|static)\s+)*function\s/mi', $src, $sig, PREG_OFFSET_CAPTURE, $ini + strlen($m[0][0][0]))
            ? $sig[0][1] : strlen($src);
        $cuerpo = '';
        foreach (token_get_all('<?php ' . substr($src, $ini, $fin - $ini)) as $t) {
            $cuerpo .= is_array($t) && in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : (is_array($t) ? $t[1] : $t);
        }
        if (strpos($cuerpo, '$this') !== false) {
            fwrite(STDERR, "error: $met usa \$this en $file\n");
            exit(1);
        }
        $src = preg_replace($re, '$1static function$3', $src);
    }
    return $src;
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

    $rel = substr($file, strlen($base) + 1);
    if (isset($estaticos[$rel])) {
        $src = hacerEstaticos($src, $estaticos[$rel], $file);
    }
    foreach ($reemplazos[$rel] ?? [] as [$de, $a]) {
        if (strpos($src, $a) === false && substr_count($src, $de) !== 1) {
            fwrite(STDERR, "error: no encontré \"$de\" en $file\n");
            exit(1);
        }
        $src = str_replace($de, $a, $src);
    }

    if ($src !== $orig) {
        file_put_contents($file, $src);
        $changed++;
    }
}

fwrite(STDERR, "patch-pear-php8: $changed archivos modificados\n");
