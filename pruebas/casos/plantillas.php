<?php
class Saludador { public $p = 'prop'; function saludo($n) { return "hola $n"; } }
function plantilla($lib, $tpl) {
    require_once $lib; $s = new Smarty(); $s->template_dir = APP . '/tpl'; $s->compile_dir = '/tmp/c' . getmypid(); mkdir($s->compile_dir);
    $s->assign(array('n' => "ñandú <b> 'x' aan", 'l' => array('a', 'b', 'c'), 'm' => array('x' => array('nombre' => 'Fernández'), 'y' => array('nombre' => '')),
        'vacio' => array(), 'fecha' => 1577934245, 'op' => array(1 => 'Uno', 2 => 'D<os'), 'o' => new Saludador(), 't' => "una\n<i>dos</i> tres"));
    $a = $s->fetch($tpl); $b = $s->fetch($tpl); // la segunda sale de la plantilla ya compilada
    return array($a, $a === $b);
}
return array(
    'smarty2-completo' => function () { return plantilla('visual/smarty/libs/Smarty.class.php', 'completo.tpl'); },
    'smarty3-completo' => function () { return plantilla('visual/smarty3/libs/Smarty.class.php', 'completo3.tpl'); },
    'smarty2-error' => function () { file_put_contents('/tmp/mal.tpl', '{if $a}'); require_once 'visual/smarty/libs/Smarty.class.php'; $s = new Smarty(); $s->compile_dir = '/tmp'; return $s->fetch('file:/tmp/mal.tpl'); },
);
