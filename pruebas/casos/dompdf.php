<?php
/** Posición de cada texto, línea y rectángulo del PDF: detecta encimados y corrimientos, no solo si "da error". */
function posiciones($html, $papel = 'A5') {
    require_once 'formato/dompdf/autoload.inc.php'; $i = imagecreatetruecolor(30, 20); imagepng($i, '/tmp/dp' . getmypid() . '.png');
    $p = new Dompdf\Dompdf(array('fontCache' => '/tmp', 'tempDir' => '/tmp', 'chroot' => '/tmp')); $p->setPaper($papel); $p->loadHtml(str_replace('IMG', '/tmp/dp' . getmypid() . '.png', $html)); $p->render();
    preg_match_all('/[\d.-]+ [\d.-]+ Td|[\d. -]+ re|[\d.-]+ [\d.-]+ [ml]\b|[\d. -]+ (?:rg|RG|cm)|\[\(.*?\)\] TJ/s', $p->output(array('compress' => 0)), $m);
    return array($p->getCanvas()->get_page_count(), array_map('utf8_encode', $m[0]));
}
$c = array(
    'parrafos' => '<h1>A</h1><p>B</p><p>C<br>D</p><hr><h3>E</h3>', 'div' => '<div style="margin:10px;padding:5px;border:2px dashed #00f">A<div style="height:50px;background:#eee">B</div></div><div>C</div>',
    'minmax' => '<div style="min-height:80px">A</div><div style="max-height:10px;overflow:hidden">B<br>C<br>D</div><div style="width:50%;min-width:200px;max-width:220px;background:red">E</div><div style="overflow:auto;max-height:30px"></div><p>F</p>',
    'tabla' => '<table border="1" style="width:100%;border-collapse:collapse"><thead><tr><th>A</th><th style="width:30%">B</th></tr></thead><tbody><tr><td rowspan="2">C</td><td>D</td></tr><tr><td style="height:40px;vertical-align:middle">E</td></tr><tr><td colspan="2" align="right">F</td></tr></tbody></table><p>G</p>',
    'tabla-alto' => '<table style="min-height:100px;height:120px"><tr><td>A</td></tr><tr><td>B</td></tr></table><p>C</p>', 'tabla-larga' => '<table><thead><tr><th>T</th></tr></thead>' . str_repeat('<tr><td>fila</td></tr>', 70) . '</table>',
    'imagen' => '<p>A <img src="IMG"> B</p><img src="IMG" style="width:100px"><img src="IMG" height="40"><img src="IMG" style="max-width:10px"><p>C</p>',
    'flotante' => '<div style="float:left;width:100px">A</div><div style="float:right">B</div><p style="clear:both">C</p>', 'absoluto' => '<div style="position:absolute;top:50px;left:40px">A</div><div style="position:fixed;bottom:0;right:10px;height:20px">B</div><p>C</p><div style="position:relative;top:5px">D</div>',
    'listas' => '<ul><li>A</li><li>B<ol start="3"><li>C</li><li style="list-style-type:upper-roman">D</li></ol></li></ul><p>E</p>', 'texto' => '<p style="text-align:justify;line-height:1.5">' . str_repeat('palabra larga ', 40) . '</p><p style="text-align:center"><b>N</b> <i>I</i> <u>U</u> <span style="font-size:20px">G</span> <sup>x</sup></p><pre>a  b
c</pre>',
    'saltos' => '<style>@page{margin:30px}.s{page-break-after:always}</style><p class="s">A</p><p class="s">B</p><p style="page-break-inside:avoid">C</p>', 'inline-block' => '<div style="display:inline-block;width:60px;background:#ccc">A</div><span style="padding:4px;border:1px solid">B</span><p style="margin-top:-5px">C</p>',
    'invalido' => '<p style="width:auto;height:abc;margin:auto;font-size:foo">A<table><td>B</table><div style="margin:0 auto;width:100px">C</div>', 'radios' => '<div style="border-radius:5px;border:1px solid #000;background:#fee;opacity:.5">A</div><p style="letter-spacing:2px;text-indent:20px;text-transform:uppercase">b c</p>',
);
$r = array(); foreach ($c as $k => $h) $r["dompdf-$k"] = function () use ($h) { return posiciones($h); }; return $r;
