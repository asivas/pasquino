<?php
/** Usos de PHPExcel copiados de las aplicaciones. El .xlsx se lee por su XML, sin pasar por la librería que lo escribió. */
function guardado($x, $tipo = 'Excel2007', $pre = true) {
    $w = PHPExcel_IOFactory::createWriter($x, $tipo); if ($tipo == 'Excel2007') $w->setPreCalculateFormulas($pre);
    ob_start(); $w->save('php://output'); return ob_get_clean();
}
function desarmar($bin) {
    $f = tempnam('/tmp', 'x'); file_put_contents($f, $bin); $z = new ZipArchive(); if ($z->open($f) !== true) return 'no es un zip';
    $xml = function ($n) use ($z) { $t = $z->getFromName($n); return $t === false ? null : simplexml_load_string($t); };
    $s = array(); $x = $xml('xl/sharedStrings.xml'); if ($x) foreach ($x->si as $i) $s[] = isset($i->t) ? (string)$i->t : implode('', array_map('strval', $i->xpath('.//*[local-name()="t"]')));
    $st = $xml('xl/styles.xml'); $fmt = array(); if (isset($st->numFmts->numFmt)) foreach ($st->numFmts->numFmt as $n) $fmt[(int)$n['numFmtId']] = (string)$n['formatCode'];
    $si = function ($n) { return isset($n[0]) && !in_array((string)$n['val'], array('0', 'false'), true) ? 1 : 0; };
    $estilo = function ($i) use ($st, $fmt, $si) { $xf = $st->cellXfs->xf[(int)$i]; $f = $st->fonts->font[(int)$xf['fontId']]; $r = $st->fills->fill[(int)$xf['fillId']]->patternFill; $n = (int)$xf['numFmtId'];
        $e = array('neg' => $si($f->b), 'cur' => $si($f->i), 'letra' => $f->name['val'] . ' ' . (float)$f->sz['val'], 'fmt' => isset($fmt[$n]) ? $fmt[$n] : $n, 'relleno' => (string)$r['patternType'] == 'solid' ? (string)$r->fgColor['rgb'] : '',
            'ajuste' => in_array((string)$xf->alignment['wrapText'], array('1', 'true')) ? 1 : 0, 'hor' => str_replace('general', '', (string)$xf->alignment['horizontal']), 'borde' => (string)$st->borders->border[(int)$xf['borderId']]->bottom['style']);
        return implode('|', array_map(function ($k, $v) { return "$k=$v"; }, array_keys($e), $e)); };
    $o = array(); $wb = $xml('xl/workbook.xml'); $o['activa'] = (int)$wb->bookViews->workbookView['activeTab']; $n = 0;
    foreach ($wb->sheets->sheet as $h) { $n++; $w = $xml("xl/worksheets/sheet$n.xml"); $c = array();
        foreach ($w->sheetData->row as $fila) foreach ($fila->c as $k) { $t = (string)$k['t']; $v = isset($k->v) ? (string)$k->v : null; if ($t == 's') $v = $s[(int)$v]; elseif ($v !== null && is_numeric($v)) $v = (string)cifras((float)$v);
            $c[(string)$k['r']] = array($t == 'n' ? '' : $t, isset($k->f) ? '=' . $k->f : '', $v, $estilo($k['s'])); }
        $a = array(); if (isset($w->cols->col)) foreach ($w->cols->col as $k) $a[$k['min'] . '-' . $k['max']] = in_array((string)$k['bestFit'], array('1', 'true')) ? 'auto ' . ((float)$k['width'] > 1 ? 'ok' : 'sin ancho') : round((float)$k['width'], 2);
        $m = array(); if (isset($w->mergeCells->mergeCell)) foreach ($w->mergeCells->mergeCell as $k) $m[] = (string)$k['ref'];
        $p = isset($w->sheetViews->sheetView->pane) ? $w->sheetViews->sheetView->pane['topLeftCell'] . '/' . $w->sheetViews->sheetView->pane['state'] : '';
        $o[(string)$h['name']] = array('celdas' => $c, 'anchos' => $a, 'combinadas' => $m, 'panel' => $p); }
    $p = $xml('docProps/core.xml'); $o['titulo'] = implode('', array_map('strval', $p->xpath('//*[local-name()="title"]')));
    return $o;
}
function honorarios() {
    require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $x->setActiveSheetIndex(0); $todos = $x->getActiveSheet(); $os = $x->createSheet()->setTitle('OSDE_310');
    foreach (array($todos, $os) as $h) { $e = new PHPExcel_Style(); $e->getFont()->setBold(true);
        $h->setCellValue('A1', 'Nro Estudio')->setCellValue('B1', 'Fecha')->setCellValue('C1', 'Paciente')->setCellValue('D1', 'Código')->setCellValue('E1', 'Descripción')->setCellValue('F1', 'Valor Profesional')->setCellValue('G1', 'Sobreturno'); $h->duplicateStyle($e, 'A1:G1');
        foreach (range('A', 'G') as $c) $h->getColumnDimension($c)->setAutoSize(true); $h->freezePane('A2');
        foreach (array(array('101', '24/12/2026', 'Ñandú, José', '0034', "Rx <tórax> & 'más' x 2", '1500.50', ''), array(102, '01/02/2026', "O'Hara", '12-3', 'Eco', 2000, 'Sobreturno'), array(103, null, '', '1e3', '', null, '')) as $i => $f) { $col = 0;
            foreach (array_slice($f, 0, 5) as $v) $h->setCellValueByColumnAndRow($col++, 3 + $i, $v);
            $h->setCellValueExplicitByColumnAndRow($col++, 3 + $i, $f[5], PHPExcel_Cell_DataType::TYPE_NUMERIC)->setCellValueByColumnAndRow($col++, 3 + $i, $f[6]); }
        $h->getColumnDimension('E')->setWidth(49); $h->getStyle('E1:E' . $h->getHighestRow())->getAlignment()->setWrapText(true); $h->getStyle('F1:F' . $h->getHighestRow())->getNumberFormat()->setFormatCode('$ #,##0.00'); $h->setCellValue('F2', '=SUM(F3:F6)'); $h->freezePane('A3'); }
    $todos->setTitle('Todos'); $x->getProperties()->setTitle('Médico Ñ'); return $x;
}
function liquidacion() {
    require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $x->removeSheetByIndex(0); $x->getProperties()->setTitle('Liquidación'); $h = $x->createSheet(); $h->setTitle('Dr. Pérez');
    foreach (array('Fecha', 'Paciente', 'Código', 'Dni', 'Estudio', 'OS', 'Nro', 'Acordado') as $i => $t) $h->setCellValueByColumnAndRow($i, 1, $t); $h->getStyle('A1:H1')->getFont()->setBold(true);
    foreach (array(array('0034', 'Rx x 2', 2), array('99', 'Eco', 1), array('7', 'Mamo x 3', 3)) as $i => $f) { $r = $i + 2;
        $h->setCellValueByColumnAndRow(0, $r, '24/12/2026')->setCellValueExplicitByColumnAndRow(2, $r, $f[0], PHPExcel_Cell_DataType::TYPE_STRING)->setCellValueByColumnAndRow(3, $r, '30111222')->setCellValueByColumnAndRow(4, $r, $f[1])
          ->setCellValueExplicitByColumnAndRow(7, $r, "=\$K\$3*VLOOKUP(C$r,'Valores'!\$A\$2:\$D\$4,4,FALSE)*IF(ISNUMBER(SEARCH(\"x {$f[2]}\",E$r)),{$f[2]},1)", PHPExcel_Cell_DataType::TYPE_FORMULA); }
    $h->setCellValue('K3', 15.5 / 100); $h->getStyle('K3')->getNumberFormat()->setFormatCode('0.##%'); $h->setCellValueExplicit('K4', '=SUM(H2:H4)', PHPExcel_Cell_DataType::TYPE_FORMULA); $h->getStyle('H2:H4')->getNumberFormat()->setFormatCode('$ #,##0.00');
    foreach (array('A' => 12, 'B' => 30, 'E' => 49) as $c => $w) $h->getColumnDimension($c)->setWidth($w); $h->getStyle('E1:E4')->getAlignment()->setWrapText(true); $h->freezePane('A2');
    $v = $x->createSheet(); $v->setTitle('Valores'); foreach (array('0034' => 1000, '7' => '250.5', '99' => 333.33) as $c => $p) { $r = isset($r2) ? ++$r2 : $r2 = 2; $v->setCellValueExplicitByColumnAndRow(0, $r, $c, PHPExcel_Cell_DataType::TYPE_STRING)->setCellValueByColumnAndRow(1, $r, "Práctica $c")->setCellValueExplicitByColumnAndRow(3, $r, $p, PHPExcel_Cell_DataType::TYPE_NUMERIC); }
    foreach (array('A', 'B', 'C', 'D') as $c) $v->getColumnDimension($c)->setAutoSize(true); $x->setActiveSheetIndex(0); return $x;
}
/** Lee como PracticaMod (celda por celda) y como LectorValores (toArray). */
function leido($f) {
    require_once 'formato/xls/PHPExcel/IOFactory.php'; $h = PHPExcel_IOFactory::load($f)->getActiveSheet(); $c = array();
    for ($i = 1; $i <= $h->getHighestRow(); $i++) $c[] = array($h->getCellByColumnAndRow(0, $i)->getValue(), $h->getCellByColumnAndRow(1, $i)->getValue(), $h->getCellByColumnAndRow(2, $i)->getValue());
    return cifras(array($h->getTitle(), $h->getHighestColumn(), $c, $h->toArray(null, true, false, false), $h->toArray(null, true, true, true)));
}
/** Los decimales con 12 cifras: PHP 5.6 y 8 los imprimen con distinta precisión. */
function cifras($v) { if (is_array($v)) return array_map('cifras', $v); return is_float($v) || (is_int($v) && abs($v) > 1e12) ? (float)sprintf('%.11e', $v) : $v; }
function tmp($bin, $ext) { $f = tempnam('/tmp', 'l') . ".$ext"; file_put_contents($f, $bin); return $f; }
function error($f) { try { return $f(); } catch (Exception $e) { return implode(',', array_filter(array('PHPExcel_Reader_Exception', 'PHPExcel_Exception', 'Exception'), function ($c) use ($e) { return $e instanceof $c; })) . ': ' . preg_replace('~/tmp/\w+~', '/tmp/X', $e->getMessage()); } }
return array(
    'excel-honorarios' => function () { return desarmar(guardado(honorarios())); },
    'excel-liquidacion' => function () { return desarmar(guardado(liquidacion())); },
    'excel-sin-calcular' => function () { return desarmar(guardado(liquidacion(), 'Excel2007', false)); },
    'excel-estadisticas' => function () { require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $x->setActiveSheetIndex(0); $h = $x->getActiveSheet(); $r = 1;
        foreach (array('Eco' => array(1, 2), 'Rx' => array(30, 40)) as $t => $v) { $c = $h->getCellByColumnAndRow(0, $r)->setValue($t); $e = $h->getStyle($c->getCoordinate()); $e->getFont()->setBold(true);
            $e->applyFromArray(array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'FFFF00')), 'font' => array('italic' => true, 'size' => 14), 'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER), 'borders' => array('bottom' => array('style' => PHPExcel_Style_Border::BORDER_THIN))));
            foreach ($v as $i => $n) $h->getCellByColumnAndRow($i + 1, $r)->setValue($n); $r++; }
        foreach (range('A', 'C') as $c) $h->getColumnDimension($c)->setAutoSize(true); $h->setTitle('Resumen prácticas'); $b = $x->createSheet(1); $b->getCellByColumnAndRow(0, 1)->setValue('mes'); $b->setTitle('Resumen base'); $b->mergeCells('A2:C2'); $b->setSharedStyle($e, 'A1:B1');
        return array((int)$h->getHighestRow(), $h->getHighestColumn(), $x->getSheetCount(), $x->getSheetNames(), desarmar(guardado($x))); },
    'excel-tipos' => function () { require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $h = $x->getActiveSheet(); $o = array();
        foreach (array('00123', '12.50', '12,50', '=1+1', '=', '1e5', '0', '-3.0', true, false, null, '', '24/12/2026', '20301112223', '123456789012345678', 1.1, 0.1 + 0.2, ' 5', '5 ', '+54', '50%', '$ 10', 'TRUE', '#N/A', "a\nb", '.5', '5.', '0x1A', '-', '0.0', '01', '1.234.567') as $i => $v) { $h->setCellValueByColumnAndRow(0, $i + 1, $v); $c = $h->getCell('A' . ($i + 1)); $o[] = array($v, $c->getDataType(), $c->getValue()); }
        return cifras(array($o, desarmar(guardado($x)))); },
    'excel-columnas' => function () { require_once 'formato/xls/PHPExcel.php'; return array(PHPExcel_Cell::stringFromColumnIndex(0), PHPExcel_Cell::stringFromColumnIndex(27), PHPExcel_Cell::columnIndexFromString('A'), PHPExcel_Cell::columnIndexFromString('AB'), PHPExcel_Cell::coordinateFromString('B7'), PHPExcel_Shared_Date::PHPToExcel(mktime(0, 0, 0, 12, 24, 2026)), PHPExcel_Shared_Date::ExcelToPHP(46380), PHPExcel_Style_NumberFormat::toFormattedString(1234.5, '#,##0.00'), PHPExcel_Style_NumberFormat::toFormattedString(46380, 'dd/mm/yyyy'), PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE); },
    'excel-formatos' => function () { require_once 'formato/xls/PHPExcel.php'; $o = array();
        foreach (array('General', '@', '0', '0.00', '#,##0', '#,##0.00', '$ #,##0.00', '"$"#,##0.00_-', '$#,##0_-', '0%', '0.00%', '0.##%', '0.0%', '0.##', '#.##', '00000', '[Red]#,##0.00', '#,##0.00;-#,##0.00', '#,##0.00;[Red]-#,##0.00', '0.00E+00', 'dd/mm/yyyy', 'dd/mm/yy', 'yyyy-mm-dd', 'd/m/y h:mm', 'dd/mm/yyyy hh:mm', 'h:mm:ss', 'mmm-yy', 'mm-dd-yy') as $f)
            foreach (array(0, 1, -1, 0.155, 1234.5, -1234.567, 1000000, 46380, 46380.75, '12', 'texto', '', null) as $v) $o[$f][json_encode($v)] = (string)PHPExcel_Style_NumberFormat::toFormattedString($v, $f);
        return $o; },
    'excel-por-numero' => function () { require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $h = $x->getActiveSheet(); $o = array(); $p = function ($t) use ($h, &$o) { $o[] = array($t, $h->getHighestColumn(), (int)$h->getHighestRow(), $h->getHighestDataColumn()); };
        $p('nueva'); $h->getColumnDimensionByColumn(0)->setWidth(11); $p('ancho 0'); $h->getColumnDimensionByColumn(2)->setAutoSize(true); $p('ancho 2'); foreach (array('a', 'texto largo largo', 'c', 'd') as $i => $v) $h->setCellValueByColumnAndRow($i, 1, $v); $p('valores');
        $h->setCellValueExplicitByColumnAndRow(1, 2, '007', 's'); $o[] = $h->getCellByColumnAndRow(1, 2)->getCoordinate(); $o[] = array($h->cellExistsByColumnAndRow(1, 2), $h->cellExistsByColumnAndRow(2, 2)); $h->getStyleByColumnAndRow(3, 1)->getFont()->setBold(true); $o[] = $h->getStyle('D1')->getFont()->getBold();
        $h->mergeCellsByColumnAndRow(0, 4, 2, 4); $h->mergeCellsByColumnAndRow(0, 5, 1, 5); $h->unmergeCellsByColumnAndRow(0, 5, 1, 5); $o[] = array_values($h->getMergeCells()); $h->setBreakByColumnAndRow(0, 9, 1); $o[] = array_keys($h->getBreaks()); $h->setAutoFilterByColumnAndRow(0, 1, 3, 1); $o[] = $h->getAutoFilter()->getRange(); $h->freezePaneByColumnAndRow(1, 2); $o[] = $h->getFreezePane(); $h->setSelectedCellByColumnAndRow(2, 3); $o[] = $h->getActiveCell();
        $h->getCommentByColumnAndRow(1, 1)->getText()->createTextRun('nota'); $o[] = array_keys($h->getComments()); $h->getPageSetup()->setPrintAreaByColumnAndRow(0, 1, 3, 4); $o[] = $h->getPageSetup()->getPrintArea(); $p('todo');
        $h->insertNewColumnBeforeByIndex(1, 2); $p('insertar'); $o[] = $h->toArray(); $h->removeColumnByIndex(1); $p('quitar'); $h->removeColumnByIndex(0, 2); $o[] = $h->toArray(); $f = tempnam(sys_get_temp_dir(), 'x'); PHPExcel_IOFactory::createWriter($x, 'Excel2007')->save($f); $z = new ZipArchive(); $z->open($f);
        foreach (simplexml_load_string($z->getFromName('xl/worksheets/sheet1.xml'))->cols->col as $c) $o['col'][] = array((int)$c['min'], (int)$c['max'], round((float)$c['width']), (string)$c['bestFit']); return $o; },
    'excel-hoja' => function () { require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $h = $x->getActiveSheet(); $h->fromArray(array(array('a', 'b'), array(1, 2)), null, 'B2'); $h->insertNewRowBefore(3, 1); $h->removeRow(2); $h->getRowDimension(2)->setRowHeight(30); $h->mergeCellsByColumnAndRow(0, 5, 2, 5); $h->getStyleByColumnAndRow(1, 3)->getFont()->setBold(true); $h->freezePaneByColumnAndRow(1, 2);
        return array($x->getSheetByName('nada'), $h instanceof PHPExcel_Worksheet, $x instanceof PHPExcel, $h->getCell('B3') instanceof PHPExcel_Cell, $h->cellExistsByColumnAndRow(1, 3), $h->cellExistsByColumnAndRow(9, 9), $h->calculateWorksheetDimension(), $h->toArray(), $h->rangeToArray('B2:C3'), desarmar(guardado($x))); },
    'excel-recorrer' => function () { $h = honorarios()->getSheet(0); $o = array(); foreach ($h->getRowIterator() as $f) { $i = $f->getCellIterator(); $i->setIterateOnlyExistingCells(false); foreach ($i as $k => $c) $o[] = array($k, $c->getCoordinate(), $c->getColumn(), $c->getCalculatedValue(), $c->getFormattedValue()); } return $o; },
    'excel-leer-xlsx' => function () { return array(leido(tmp(guardado(honorarios()), 'xlsx')), leido(tmp(guardado(liquidacion()), 'xlsx'))); },
    'excel-leer-xls' => function () { return leido(tmp(guardado(honorarios(), 'Excel5'), 'xls')); },
    'excel-leer-archivo-xlsx' => function () { return leido(APP . '/xls/precios.xlsx'); },
    'excel-leer-archivo-xls' => function () { return leido(APP . '/xls/precios.xls'); },
    'excel-leer-sin-extension' => function () { copy(APP . '/xls/precios.xlsx', '/tmp/phpAbC'); copy(APP . '/xls/precios.xls', '/tmp/phpDeF'); return array(leido('/tmp/phpAbC'), leido('/tmp/phpDeF')); },
    'excel-csv' => function () { return array(guardado(honorarios(), 'CSV'), leido(tmp("a,b,c\n1,\"x, y\",\"3,5\"\n007,ñ,\n", 'csv'))); },
    'excel-html' => function () { return array_values(array_filter(array_map('trim', explode("\n", html_entity_decode(strip_tags(preg_replace('~<style.*?</style>~s', '', guardado(honorarios(), 'HTML'))), ENT_QUOTES, 'UTF-8'))), 'strlen')); },
    'excel-pdf' => function () { $x = honorarios(); $ok = PHPExcel_Settings::setPdfRenderer(PHPExcel_Settings::PDF_RENDERER_DOMPDF, '/var/pasquino/formato/dompdf/'); $p = guardado($x, 'PDF'); return array($ok, substr($p, 0, 5), strlen($p) > 1000, preg_match_all('~/Type\s*/Page\b~', $p, $m)); },
    'excel-errores' => function () { require_once 'formato/xls/PHPExcel.php'; $x = new PHPExcel(); $h = $x->getActiveSheet(); $h->setTitle('uno');
        return array(error(function () use ($h) { $h->setTitle(str_repeat('a', 32)); }), error(function () use ($h) { $h->setTitle('a/b'); }), error(function () { PHPExcel_IOFactory::load('/tmp/no-esta.xlsx'); }), error(function () use ($x) { $x->setActiveSheetIndex(9); }), error(function () use ($h) { $h->getCell('A1:B2'); }),
            error(function () use ($h) { $h->setCellValue('A9', '=1/0'); return $h->getCell('A9')->getCalculatedValue(); }), error(function () use ($h) { $h->setCellValue('A9', '=NADA(1'); return $h->getCell('A9')->getCalculatedValue(); }), error(function () use ($x) { return $x->createSheet()->setTitle('uno')->getTitle(); })); },
);
