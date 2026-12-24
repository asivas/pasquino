<?php
/**
 * API de PHPExcel 1.8 sobre PhpSpreadsheet 1.30.9 (carpeta PhpSpreadsheet/).
 *
 * Las aplicaciones siguen usando PHPExcel_*. Cada clase nueva se registra con su nombre viejo en el momento en que se
 * carga; así también valen los tipos de los parámetros, los instanceof y los catch. Ver 02-DOCS/wiki/excel.md.
 */
if (!defined('PHPEXCEL_ROOT')) define('PHPEXCEL_ROOT', dirname(__FILE__) . '/');

final class PasquinoExcel
{
    /** Nombres viejos que no salen de la regla general, sin el prefijo PHPExcel_. */
    private static $nombres = array(
        '' => 'Spreadsheet', 'WorksheetIterator' => 'Worksheet\Iterator', 'DocumentProperties' => 'Document\Properties', 'DocumentSecurity' => 'Document\Security',
        'Calculation_Function' => 'Calculation\Category', 'CalcEngine_CyclicReferenceStack' => 'Calculation\Engine\CyclicReferenceStack', 'CalcEngine_Logger' => 'Calculation\Engine\Logger',
        'CachedObjectStorage_CacheBase' => 'Collection\Cells', 'Shared_String' => 'Shared\StringHelper', 'Shared_Excel5' => 'Shared\Xls',
        'Reader_Abstract' => 'Reader\BaseReader', 'Reader_Excel2007' => 'Reader\Xlsx', 'Reader_Excel5' => 'Reader\Xls', 'Reader_Excel2003XML' => 'Reader\Xml', 'Reader_OOCalc' => 'Reader\Ods', 'Reader_SYLK' => 'Reader\Slk',
        'Writer_Abstract' => 'Writer\BaseWriter', 'Writer_Excel2007' => 'Writer\Xlsx', 'Writer_Excel5' => 'Writer\Xls', 'Writer_OpenDocument' => 'Writer\Ods', 'Writer_CSV' => 'Writer\Csv', 'Writer_HTML' => 'Writer\Html', 'Reader_CSV' => 'Reader\Csv', 'Reader_HTML' => 'Reader\Html',
        'Writer_PDF_DomPDF' => 'Writer\Pdf\Dompdf', 'Writer_PDF_mPDF' => 'Writer\Pdf\Mpdf', 'Writer_PDF_tcPDF' => 'Writer\Pdf\Tcpdf',
        'Style_Supervisor' => 'Style\Supervisor', 'Comment' => 'Comment', 'Theme' => 'Theme', 'NamedRange' => 'NamedRange', 'HashTable' => 'HashTable',
        'IComparable' => 'IComparable', 'ReferenceHelper' => 'ReferenceHelper', 'Exception' => 'Exception',
    );
    /** Clases que necesitan código propio: están en PHPExcel/compat.php. */
    private static $propias = array('Settings', 'IOFactory', 'Shared_Date', 'CachedObjectStorageFactory', 'Writer_PDF', 'Shared_ZipArchive');
    private static $espacios = array('PhpOffice\\PhpSpreadsheet\\' => 'PhpSpreadsheet/', 'Composer\\Pcre\\' => 'Composer/Pcre/', 'ZipStream\\' => 'ZipStream/', 'Complex\\' => 'Complex/', 'Matrix\\' => 'Matrix/', 'Psr\\SimpleCache\\' => 'Psr/SimpleCache/');

    public static function cargar($clase)
    {
        if (strncmp($clase, 'PHPExcel', 8) === 0 && ($clase === 'PHPExcel' || $clase[8] === '_')) {
            $viejo = (string)substr($clase, 9);
            if (in_array($viejo, self::$propias, true)) require_once PHPEXCEL_ROOT . 'PHPExcel/compat.php';
            elseif ($nueva = self::nueva($viejo)) class_exists($nueva) || interface_exists($nueva); // al cargarla queda registrada
            return;
        }
        foreach (self::$espacios as $e => $carpeta) {
            if (strncmp($clase, $e, strlen($e)) !== 0) continue;
            $f = PHPEXCEL_ROOT . 'PhpSpreadsheet/' . $carpeta . str_replace('\\', '/', substr($clase, strlen($e))) . '.php';
            if (!is_file($f)) return;
            require_once $f;
            if ($e === 'PhpOffice\\PhpSpreadsheet\\') self::registrar($clase, substr($clase, strlen($e)));
            return;
        }
    }

    private static function nueva($viejo)
    {
        if (isset(self::$nombres[$viejo])) return 'PhpOffice\\PhpSpreadsheet\\' . self::$nombres[$viejo];
        $n = str_replace('_', '\\', $viejo); $ultimo = substr($n, (int)strrpos('\\' . $n, '\\'));
        foreach (array($n, "$n\\$ultimo") as $c) if (is_file(PHPEXCEL_ROOT . 'PhpSpreadsheet/PhpSpreadsheet/' . str_replace('\\', '/', $c) . '.php')) return 'PhpOffice\\PhpSpreadsheet\\' . $c;
        return null;
    }

    private static function registrar($clase, $corto)
    {
        $viejos = array_keys(self::$nombres, $corto, true);
        if (!$viejos) $viejos[] = preg_replace('/^(?:(.*)_)?(\w+?)_\2$/', '$1$2', str_replace('\\', '_', $corto));
        foreach ($viejos as $v) {
            $n = $v === '' ? 'PHPExcel' : "PHPExcel_$v";
            if (!in_array($v, self::$propias, true) && !class_exists($n, false) && !interface_exists($n, false)) class_alias($clase, $n);
        }
    }
}
spl_autoload_register(array('PasquinoExcel', 'cargar'));

/** Nombres de PHPExcel en los arreglos de estilo: array('fill' => array('type' => ...)). */
class PasquinoExcelEstilo
{
    private static $claves = array('type' => 'fillType', 'startcolor' => 'startColor', 'endcolor' => 'endColor', 'strike' => 'strikethrough', 'superScript' => 'superscript', 'subScript' => 'subscript',
        'diagonaldirection' => 'diagonalDirection', 'allborders' => 'allBorders', 'style' => 'borderStyle', 'rotation' => 'textRotation', 'wrap' => 'wrapText', 'shrinkToFit' => 'shrinkToFit', 'readorder' => 'readOrder',
        'code' => 'formatCode', 'numberformat' => 'numberFormat');
    public static function claves(array $e)
    {
        $r = array();
        foreach ($e as $k => $v) {
            $degrade = $k === 'rotation' && (isset($e['type']) || isset($e['fillType']) || isset($e['startcolor']) || isset($e['startColor'])); // en un relleno 'rotation' no cambió
            $r[isset(self::$claves[$k]) && !$degrade ? self::$claves[$k] : $k] = is_array($v) ? self::claves($v) : $v;
        }
        return $r;
    }
}

/** Métodos que PHPExcel_Cell tenía y PhpSpreadsheet pasó a Coordinate. Acá las columnas van desde 0. */
trait PasquinoExcelCelda
{
    const DEFAULT_RANGE = 'A1:A1';
    public static function stringFromColumnIndex($i = 0) { return PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1); }
    public static function __callStatic($m, $a)
    {
        if (!method_exists('PhpOffice\PhpSpreadsheet\Cell\Coordinate', $m)) throw new BadMethodCallException("PHPExcel_Cell::$m() no existe");
        return call_user_func_array(array('PhpOffice\PhpSpreadsheet\Cell\Coordinate', $m), $a);
    }
}

trait PasquinoExcelHoja
{
    public function setSharedStyle($estilo, $rango = '') { return $this->duplicateStyle($estilo, $rango); }
    public function duplicateStyleArray($estilos = array(), $rango = '', $bordes = true) { $this->getStyle($rango)->applyFromArray($estilos, $bordes); return $this; }
    public function getDefaultStyle() { return $this->getParent()->getDefaultStyle(); }
    public function setDefaultStyle($estilo) { $f = $estilo->getFont(); $this->getDefaultStyle()->applyFromArray(array('font' => array('name' => $f->getName(), 'size' => $f->getSize()))); return $this; }
    public function getSelectedCell() { return $this->getSelectedCells(); }
    public function getCellCacheController() { return $this->getCellCollection(); }
    public function sortCellCollection() { return $this->getCellCollection(); }
}
