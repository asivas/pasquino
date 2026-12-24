<?php
class Saludador { public $p = 'prop'; function saludo($n) { return "hola $n"; } }
function plantilla($lib, $tpl) {
    require_once $lib; $s = new Smarty(); $s->template_dir = APP . '/tpl'; $s->compile_dir = '/tmp/c' . getmypid(); mkdir($s->compile_dir);
    $s->assign(array('n' => "ñandú <b> 'x' aan", 'l' => array('a', 'b', 'c'), 'm' => array('x' => array('nombre' => 'Fernández'), 'y' => array('nombre' => '')),
        'vacio' => array(), 'fecha' => 1577934245, 'op' => array(1 => 'Uno', 2 => 'D<os'), 'o' => new Saludador(), 't' => "una\n<i>dos</i> tres"));
    $a = $s->fetch($tpl); $b = $s->fetch($tpl); // la segunda sale de la plantilla ya compilada
    return array($a, $a === $b);
}
/** Una plantilla en texto con las dos versiones; $v son sus variables. */
function texto($v, $src) {
    require_once $v == 2 ? 'visual/smarty/libs/Smarty.class.php' : 'visual/smarty3/libs/Smarty.class.php'; $s = new Smarty(); $s->compile_dir = '/tmp/c' . getmypid(); @mkdir($s->compile_dir);
    $s->assign(array('nada' => null, 'txt' => 'abc', 'cero' => 0, 'l' => array('a', 'b'), 'll' => array('x' => array(1, 2), 'y' => 3), 'obj' => new ArrayObject(array(1, 2, 3)), 'n' => "ñandú <b> 'x'", 'inc' => 'file:' . APP . '/tpl/parte.tpl', 'num' => 1234.5, 'f' => '2026-12-24 10:05:00', 'raro_' => isset($GLOBALS['raro']) ? $GLOBALS['raro'] : null));
    static $n = 0; $f = '/tmp/t' . getmypid() . ++$n . '.tpl'; // un archivo por plantilla: con el mismo, Smarty reusa la compilada
    file_put_contents($f, $src); return $s->fetch("file:$f");
}
/** Cada modificador contra valores raros. "ahora" se cambia por una marca para que no dependa del reloj. */
function matriz($v, $modificadores) {
    $o = array(); $ahora = date('Y'); $ob = ob_get_level();
    foreach ($modificadores as $m) foreach (array('nulo' => null, 'vacio' => '', 'cero' => 0, 'cero-txt' => '0', 'falso' => false, 'verdad' => true, 'fecha0' => '0000-00-00', 'fecha0h' => '0000-00-00 00:00:00', 'fecha' => '2019-02-30', 'num' => -12.345, 'num-txt' => '1234.5', 'html' => "<a href='x'>&amp;\"é</a>\n", 'latin1' => "a\xf1o", 'largo' => 'una frase, algo más larga que el corte. Otra.', 'numero-y-texto' => '12abc') as $k => $val) {
        $GLOBALS['raro'] = $val; try { $r = texto($v, '[{$raro_|' . $m . '}]'); } catch (Exception $e) { $r = 'EXC ' . $e->getMessage(); while (ob_get_level() > $ob) ob_end_clean(); }
        $o[$m][$k] = str_replace($ahora, 'AHORA', bin2hex($r) === '' ? '' : (preg_match('//u', $r) ? $r : 'hex ' . bin2hex($r)));
    }
    return $o;
}
$cuenta = '{$l|@count}{$nada|@count}{$txt|@count}{$cero|@count}{$obj|@count}{$nohay|@count}|{if count($nada) == 0}V{else}F{/if}{if count($l) > 1}V{else}F{/if}{if sizeof($txt) == 1}V{else}F{/if}';
return array(
    'smarty2-count' => function () use ($cuenta) { return texto(2, $cuenta); },
    'smarty3-count' => function () use ($cuenta) { return texto(3, $cuenta . '|{$l|count}{$nada|count}{$ll|count}{$x = count($l)}{$x}{COUNT($nada)}'); },
    'smarty3-varios' => function () { return texto(3, '{$n|escape}|{$n|escape:"javascript"}|{$n|escape:"url"}|{$n|upper}|{$n|truncate:8}|{$num|number_format:2:",":"."}|{$f|date_format:"%d/%m/%Y %H:%M"}|{$nada|default:"-"}|{$l[0]}{$ll.x[1]}{$ll["y"]}|{foreach $l as $i}{$i@index}{$i}{if !$i@last},{/if}{foreachelse}no{/foreach}|{for $k=1 to 3}{$k}{/for}|{section name=s loop=$l}{$l[s]}{/section}|{$l|implode:"-"}|{"a`$txt`b"}|{literal}{$x}{/literal}|{capture name=c}cap{/capture}{$smarty.capture.c}|{math equation="x*2" x=$num}|{strip} a   b {/strip}|{$txt|cat:"d"|capitalize}|{if isset($nada)}V{else}F{/if}{if empty($cero)}V{/if}{if $l}V{/if}{if "0"}V{else}F{/if}|{function name=fn a=1}[{$a}]{/function}{fn}{fn a=2}|{$num+1}|{$obj->count()}|{while $cero < 2}{$cero++}{/while}|{html_options options=$l selected=1}|{nocache}{$txt}{/nocache}|{ldelim}{rdelim}|{* c *}{assign var=z value=$txt|upper}{$z}{append var=l value="c"}{$l|implode:""}'); },
    'smarty3-tipos' => function () { return texto(3, '{$vacio=""}{$vacio|number_format:2}|{$nada|number_format:2}|{$txt|number_format:2}|{number_format($num,1)}|{$vacio|round}|{$txt|abs}|{if in_array(1,$nada)}V{else}F{/if}|{if in_array("a",$l)}V{else}F{/if}|{implode("-",$l)}{implode($l,"-")}{implode("-",$nada)}|{$l|strlen}|{$l|trim}|{array_sum($nada)}|{date("Y",$vacio)}|{max($txt)}|{max($cero,3)}|{$nada|array_keys}|{explode("",$txt)}|{$n|strtoupper}|{$l|json_encode}|{end($l)}{reset($l)}|{substr($txt,1)}|{$cero|@sizeof}|{str_replace("a","z",$txt)}|{array_shift($l)}{$l|@count}|{$f|number_format:2}'); },
    'smarty3-indice-en-texto' => function () { return texto(3, '{$v=""}[{$v.campo}|{$v.a.b}|{$v.campo|escape}|{$v.campo|default:"-"}|{$v.campo|number_format:2}|{if $v.campo}V{elseif $v.b == "x"}X{else}F{/if}|{if $l[0] == "a" && !$v.c}V{/if}|{if isset($ll.x)}V{/if}{if empty($v.z)}V{/if}{if isset($v.z)}V{else}F{/if}|{$l[1]}{$ll.x[0]}{$ll["y"]}{$ll.y + 1}|{end($ll.x)}|{$ll.y = 7}{$ll.y}{$ll.y++}{$ll.y}|{$obj->count()}|{$ll.nada}|{foreach $ll.x as $i}{$i}{/foreach}|{if $ll.x|@count > 1}V{/if}|{assign var=q value=$v.a}{$q}|{$q=$v.a}{$q}|{foreach $v.a as $i}{$i}{foreachelse}nada{/foreach}|{foreach from=$ll.x item=i}{$i}{/foreach}|{html_options options=$v.a}{include file=$inc p=$v.a}|{cycle values=$ll.x}|{section name=s loop=$ll.x}{$ll.x[s]}{/section}|{if isset($l[$v.a])}V{else}F{/if}{if isset($ll[$v.a][$v.b])}V{else}F{/if}]'); },
    'smarty2-indice-en-texto' => function () { return texto(2, '{assign var=v value=""}[{$v.campo}|{$v.campo|escape}|{$v.campo|default:"-"}|{if $v.campo}V{elseif $v.b == "x"}X{else}F{/if}|{$l[1]}{$ll.x[0]}|{if isset($ll.x)}V{/if}{if empty($v.z)}V{/if}|{if $ll.x|@count > 1}V{/if}|{assign var=q value=$v.a}{$q}|{foreach from=$v.a item=i}{$i}{foreachelse}nada{/foreach}|{foreach from=$ll.x item=i}{$i}{/foreach}|{include file=$inc p=$v.a}|{section name=s loop=$ll.x}{$ll.x[s]}{/section}]'); },
    'smarty2-tipos' => function () { return texto(2, '{$txt|number_format:2}|{$nada|number_format:2}|{$num|number_format:1:",":"."}|{$l|@implode:"-"}|{$txt|round}|{if in_array(1,$nada)}V{else}F{/if}|{if in_array("a",$l)}V{else}F{/if}|{$num|round}|{$num|round:1}|{$ll.x|@join:"/"}'); },
    'smarty3-incluir' => function () { return texto(3, "<p>\n{include file=\$inc n='uno'}\n</p>{include file=\$inc n='dos'}"); },
    'smarty3-herencia' => function () { file_put_contents('/tmp/base.tpl', '<h>{block name=a}A{/block}{block name=b}B{/block}</h>'); return texto(3, '{extends file="file:/tmp/base.tpl"}{block name=a}hijo {$smarty.block.parent}{/block}'); },
    'smarty3-no-existe' => function () { return texto(3, 'x{include file="nohay.tpl"}'); },
    'smarty3-php' => function () { return texto(3, 'a <?php echo 1; ?> b <?xml version="1.0"?>'); },
    'smarty3-funcion-desconocida' => function () { return texto(3, '{nohayfuncion a=1}'); },
    'smarty3-matriz' => function () { return matriz(3, array('escape', 'escape:"html"', 'escape:"javascript"', 'escape:"url"', 'escape:"quotes"', 'escape:"htmlall"', 'date_format:"%d/%m/%Y"', 'date_format', 'number_format:2:",":"."', 'string_format:"%.2f"', 'string_format:"%d"', 'trim', 'lower', 'upper', 'ucfirst', 'capitalize', 'json_encode', 'replace:"a":"b"', 'regex_replace:"/[aeiou]/":"_"', 'default:"-"', 'truncate:10', 'truncate:10:"...":true', 'cat:"x"', 'count_characters', 'count_words', 'nl2br', 'strip_tags', 'strip', 'indent:2', 'spacify', 'wordwrap:10', 'is_array', 'round', 'intval', 'strlen', 'substr:0:3')); },
    'smarty3-fecha-cero' => function () { return texto(3, '{"0000-00-00"|strtotime}'); },
    'smarty2-matriz' => function () { return matriz(2, array('escape', 'escape:"html"', 'escape:"javascript"', 'escape:"url"', 'escape:"quotes"', 'escape:"htmlall"', 'date_format:"%d/%m/%Y"', 'date_format', 'number_format:2:",":"."', 'string_format:"%.2f"', 'string_format:"%d"', 'trim', 'lower', 'upper', 'ucfirst', 'capitalize', 'json_encode', 'replace:"a":"b"', 'regex_replace:"/[aeiou]/":"_"', 'default:"-"', 'truncate:10', 'truncate:10:"...":true', 'cat:"x"', 'count_characters', 'count_words', 'nl2br', 'strip_tags', 'strip', 'indent:2', 'spacify', 'wordwrap:10', 'is_array', 'round', 'intval', 'strlen', 'substr:0:3')); },
    'smarty2-varios' => function () { return texto(2, '{$n|escape}|{$n|upper}|{$n|truncate:8}|{$num|number_format:2:",":"."}|{$f|date_format:"%d/%m/%Y %H:%M"}|{$nada|default:"-"}|{$l[0]}{$ll.x[1]}|{foreach from=$l item=i name=q}{$smarty.foreach.q.index}{$i}{/foreach}|{section name=s loop=$l}{$l[s]}{/section}|{"a`$txt`b"}|{literal}{$x}{/literal}|{math equation="x*2" x=$num}|{if $l && !$nada}V{/if}{if "0"}V{else}F{/if}|{html_options options=$l selected=1}|{assign var=z value=$txt|upper}{$z}|{php}echo 5;{/php}|a <?php echo 1; ?> b'); },
    'smarty2-completo' => function () { return plantilla('visual/smarty/libs/Smarty.class.php', 'completo.tpl'); },
    'smarty3-completo' => function () { return plantilla('visual/smarty3/libs/Smarty.class.php', 'completo3.tpl'); },
    'smarty2-error' => function () { file_put_contents('/tmp/mal.tpl', '{if $a}'); require_once 'visual/smarty/libs/Smarty.class.php'; $s = new Smarty(); $s->compile_dir = '/tmp'; return $s->fetch('file:/tmp/mal.tpl'); },
);
