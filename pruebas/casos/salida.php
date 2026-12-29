<?php
return array(
    'formulario'=>function(){require_once 'HTML/QuickForm.php';$f=new HTML_QuickForm('f','post','/x');$f->addElement('text','n','Nombre',array('size'=>5));$f->addElement('select','s','S',array(1=>'a',2=>'b'));$f->addElement('date','d','F',array('format'=>'dmY','minYear'=>2020,'maxYear'=>2021));$f->addRule('n','req','required',null,'client');$f->setDefaults(array('n'=>'a"b','s'=>2,'d'=>'2020-05-04'));return array($f->validate(),$f->toHtml());},
    'baseform'=>function(){require_once 'SistemaFCE/modulo/BaseForm.class.php';$f=new BaseForm('f');$f->addElement('text','nombre','N');$r=$f->toHtml();return $r;},
    'smarty3'=>function(){require_once 'visual/smarty3/libs/Smarty.class.php';return sm();},
    'smarty2'=>function(){require_once 'visual/smarty/libs/Smarty.class.php';return sm();},
    'excel5'=>function(){return xl('Excel5');},
    'excel2007'=>function(){return xl('Excel2007');},
    'pdf'=>function(){require_once 'formato/pdf/fpdf.class.php';$p=new FPDF();$p->AddPage();$p->SetFont('Arial','',12);$p->Cell(40,10,'hola');return substr($p->Output('','S'),0,8);},
    'dompdf'=>function(){require_once 'formato/dompdf/autoload.inc.php';$c='Dompdf\\Dompdf';$p=new $c();$p->loadHtml('<p>hola</p>');$p->render();return substr($p->output(),0,5);},
    'html2text'=>function(){require_once 'formato/html2text/html2text.class.php';$c=class_exists('Html2Text')?'Html2Text':'html2text';$h=new $c('<p>Hola <b>mundo</b></p>',80);return trim($h->convert());},
    'xajax'=>function(){require_once 'visual/xajax/xajax_core/xajax.inc.php';$x=new xajax('/x');$r=new xajaxResponse();$r->assign('a','innerHTML','ñ <b>');return $r->getOutput();},
    'log-pear'=>function(){require_once 'Log.php';$l=Log::singleton('file','/tmp/l.log','t');$l->log('hola');return strpos(file_get_contents('/tmp/l.log'),'hola')>0;},
    'log-texto'=>function(){require_once 'datos/logger/textfileLogger.class.php';$l=new textfileLogger('/tmp/t.log','m');$l->log('hola',1);File::closeAll();return trim(file_get_contents('/tmp/t.log'));},
    // un filtro con espacios de más deja palabras vacías: en PHP 8 stripos() las "encuentra" y el bucle no terminaba
    'resaltar'=>function(){set_time_limit(5);require_once 'SistemaFCE/modulo/BaseMod.class.php';$o=array();foreach(array('ana','ana perez 1234','  1234','ana  ',' ',"ana  perez",'',null,'0','xx') as $f)$o[]=array($f,BaseMod::resaltar('Perez, Ana (12345670)',$f),BaseMod::resaltar('Perez, Ana (12345670)',$f,'marca'));$o[]=BaseMod::resaltar('','a b');return $o;},
    'log-adodb'=>function(){require_once 'Log/adodb.php';return 'cargado';},
);
