<?php
// Funciones que usan los casos. Compatibles con PHP 5.6 y PHP 8.
function dao(){ require_once 'DaoCosa.class.php'; $d=new DaoCosa(); $db=$d->getDb();
 $db->Execute('CREATE TEMPORARY TABLE cosa (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(50), cantidad INT NOT NULL DEFAULT 0, precio DECIMAL(10,2), nota VARCHAR(20)) CHARSET=utf8');
 $db->Execute("INSERT INTO cosa(nombre,cantidad,precio,nota) VALUES('ana',0,1.50,NULL),('beto',5,2.00,''),('0',7,NULL,'x'),('o''hara',9,3.00,'y?')"); return $d; }
function l($r){ if(!is_array($r)) return $r; $o=array(); foreach($r as $e) $o[]=array($e->getId(),$e->getNombre(),$e->getCantidad(),$e->getPrecio(),$e->getNota()); return $o; }
function por($r){ $c=new Criterio(); return $c->add($r); }
function sm(){$s=new Smarty();$s->template_dir='/app/tpl';$s->compile_dir=sys_get_temp_dir();$s->assign('n','ñandu');$s->assign('l',array(1,2));$s->assign('c',0);return $s->fetch('t.tpl');}
function xl($t){require_once 'formato/xls/PHPExcel.php';$x=new PHPExcel();$h=$x->getActiveSheet();$h->setCellValue('A1','ñ');$h->setCellValue('B1',3);$h->setCellValue('C1','=B1*2');$h->setCellValueByColumnAndRow(3,1,'=SUM(B1:C1)');$h->getStyle('A1')->getFont()->setBold(true);$f=tempnam(sys_get_temp_dir(),'x');PHPExcel_IOFactory::createWriter($x,$t)->save($f);$y=PHPExcel_IOFactory::createReader($t)->load($f)->getActiveSheet();return array($y->getCell('A1')->getValue(),$y->getCell('C1')->getCalculatedValue(),$y->getCell('D1')->getCalculatedValue());}
function login($c){ @session_start(); $m=new mysqli('base','root','prueba',getenv('BASE')); $m->query('CREATE TABLE IF NOT EXISTS usuarios(id INT PRIMARY KEY, usuario VARCHAR(20), password VARCHAR(50))'); $m->query("REPLACE INTO usuarios VALUES(7,'ana',MD5('ok'))");
 require_once 'auth/mdb2IdAuth.class.php'; eval('class AuthPrueba extends Mdb2IdAuth{ protected $dbms="mysqli"; function __construct(){ $this->dbHost="base";$this->dbName=getenv("BASE");$this->dbUser="root";$this->dbPassword="prueba";$this->id_label="id";$this->username_label="usuario";parent::__construct("",false);} }');
 $_POST=array('username'=>'ana','password'=>$c); $_SERVER['REMOTE_ADDR']='127.0.0.1'; $a=new AuthPrueba(); $a->start(); return array($a->getAuth(),$a->getAuth()?$a->getUserId():null,$a->getStatus()); }
