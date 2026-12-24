<?php
/** Clases de PHPExcel que PhpSpreadsheet cambió demasiado para alcanzar con otro nombre. */
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class PHPExcel_Settings extends PhpOffice\PhpSpreadsheet\Settings
{
    const PCLZIP = 'PHPExcel_Shared_ZipArchive';
    const ZIPARCHIVE = 'ZipArchive';
    const CHART_RENDERER_JPGRAPH = 'jpgraph';
    const PDF_RENDERER_TCPDF = 'tcPDF';
    const PDF_RENDERER_DOMPDF = 'DomPDF';
    const PDF_RENDERER_MPDF = 'mPDF';
    private static $pdf = null, $pdfRuta = null;

    // El zip y la memoria de celdas ya no se eligen: se aceptan y no hacen nada
    public static function setZipClass($zipClass) { return $zipClass === self::PCLZIP || $zipClass === self::ZIPARCHIVE; }
    public static function getZipClass() { return self::ZIPARCHIVE; }
    public static function setCacheStorageMethod($method = null, $arguments = array()) { return true; }
    public static function getCacheStorageMethod() { return 'Memory'; }
    public static function getCacheStorageClass() { return 'PHPExcel_CachedObjectStorage_Memory'; }

    public static function setPdfRenderer($libraryName, $libraryBaseDir) { return self::setPdfRendererName($libraryName) && self::setPdfRendererPath($libraryBaseDir); }
    public static function setPdfRendererName($libraryName)
    {
        if (!in_array($libraryName, array(self::PDF_RENDERER_TCPDF, self::PDF_RENDERER_DOMPDF, self::PDF_RENDERER_MPDF), true)) return false;
        self::$pdf = $libraryName;
        return true;
    }
    public static function setPdfRendererPath($libraryBaseDir)
    {
        if (!file_exists($libraryBaseDir) || !is_readable($libraryBaseDir)) return false;
        self::$pdfRuta = $libraryBaseDir;
        return true;
    }
    public static function getPdfRendererName() { return self::$pdf; }
    public static function getPdfRendererPath() { return self::$pdfRuta; }
}

class PHPExcel_IOFactory extends PhpOffice\PhpSpreadsheet\IOFactory
{
    private static $tipos = array('Excel2007' => 'Xlsx', 'Excel5' => 'Xls', 'Excel2003XML' => 'Xml', 'OOCalc' => 'Ods', 'OpenDocument' => 'Ods', 'SYLK' => 'Slk', 'CSV' => 'Csv', 'HTML' => 'Html');
    private static function tipo($t) { return isset(self::$tipos[$t]) ? self::$tipos[$t] : $t; }

    public static function createWriter(Spreadsheet $spreadsheet, string $writerType = ''): PhpOffice\PhpSpreadsheet\Writer\IWriter
    {
        return $writerType === 'PDF' ? PHPExcel_Writer_PDF::crear($spreadsheet) : parent::createWriter($spreadsheet, self::tipo($writerType));
    }
    public static function createReader(string $readerType = ''): PhpOffice\PhpSpreadsheet\Reader\IReader { return parent::createReader(self::tipo($readerType)); }
    // Las rutas de búsqueda no hacen falta: las clases se cargan solas
    public static function getSearchLocations() { return array(); }
    public static function setSearchLocations($value) {}
    public static function addSearchLocation($type = '', $location = '', $classname = '') {}
    public static function identify(string $filename, ?array $readers = null): string
    {
        $t = parent::identify($filename, $readers);
        $v = array_search($t, self::$tipos, true);
        return $v === false ? $t : $v;
    }
}

class PHPExcel_Writer_PDF
{
    private $w;
    public function __construct($excel) { $this->w = self::crear($excel); }
    public function __call($m, $a) { return call_user_func_array(array($this->w, $m), $a); }

    public static function crear($excel)
    {
        $n = PHPExcel_Settings::getPdfRendererName(); $r = PHPExcel_Settings::getPdfRendererPath();
        if ($n === null || $r === null) throw new PHPExcel_Writer_Exception('PDF Rendering library or library path has not been defined.');
        if ($n === PHPExcel_Settings::PDF_RENDERER_DOMPDF && !class_exists('Dompdf\Dompdf')) {
            if (!is_file("$r/autoload.inc.php")) throw new PHPExcel_Writer_Exception('Unable to load PDF Rendering library');
            require_once "$r/autoload.inc.php";
        }
        $c = "PHPExcel_Writer_PDF_$n";
        return new $c($excel);
    }
}

class PHPExcel_CachedObjectStorageFactory
{
    const cache_in_memory = 'Memory'; const cache_in_memory_gzip = 'MemoryGZip'; const cache_in_memory_serialized = 'MemorySerialized'; const cache_igbinary = 'Igbinary'; const cache_to_discISAM = 'DiscISAM';
    const cache_to_apc = 'APC'; const cache_to_memcache = 'Memcache'; const cache_to_phpTemp = 'PHPTemp'; const cache_to_wincache = 'Wincache'; const cache_to_sqlite = 'SQLite'; const cache_to_sqlite3 = 'SQLite3';
    public static function initialize($method = self::cache_in_memory, $arguments = array()) { return true; }
    public static function getCacheStorageMethod() { return self::cache_in_memory; }
    public static function getCacheStorageClass() { return 'PHPExcel_CachedObjectStorage_Memory'; }
    public static function getAllCacheStorageMethods() { return array(self::cache_in_memory); }
    public static function getCacheStorageMethods() { return array(self::cache_in_memory); }
    public static function finalize() {}
}

class PHPExcel_Shared_ZipArchive extends ZipArchive {}

class PHPExcel_Shared_Date extends Date
{
    public static function ExcelToPHP($dateValue = 0, $adjustToTimezone = false, $timezone = null)
    {
        $t = (int)Date::excelToTimestamp($dateValue, 'UTC');
        if (!$adjustToTimezone) return $t;
        $z = new DateTimeZone($timezone ? $timezone : date_default_timezone_get());
        return $t + $z->getOffset(new DateTime('@' . $t));
    }
    public static function ExcelToPHPObject($dateValue = 0) { return new DateTime(Date::excelToDateTimeObject($dateValue, 'UTC')->format('Y-m-d H:i:s')); }
    public static function PHPToExcel($dateValue = 0, $adjustToTimezone = false, $timezone = null) { return Date::PHPToExcel($dateValue); }
}
