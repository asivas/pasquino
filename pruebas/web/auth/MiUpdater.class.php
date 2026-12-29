<?php require_once 'SistemaFCE/util/DbUpdaterBase.class.php'; class_exists('SistemaFCE') or eval('class SistemaFCE extends Configuracion {}');
class MiUpdater extends DbUpdaterBase { static public $expectedDBVersion='0.3';
function changesVersion0_1(){ $this->executeQuery('CREATE TABLE tipo(id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(20)) CHARSET=utf8; CREATE TABLE cosa(id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(50), cantidad INT, precio DECIMAL(10,2), id_tipo INT) CHARSET=utf8'); }
function changesVersion0_3(){ $this->insert('tipo',array('nombre'=>'Uno')); $this->insert('tipo',array('nombre'=>"D'os")); $this->update('tipo',array('nombre'=>'UNO'),'id=1');
for($i=1;$i<=35;$i++) $this->insert('cosa',array('nombre'=>"cosa ñ $i",'cantidad'=>$i%4,'precio'=>$i/4,'id_tipo'=>$i%3));
$this->report(json_encode(array($this->tableExists('cosa'),$this->tableExists('nada'),$this->columnExists('cosa','precio'),$this->indexExists('cosa','PRIMARY'),$this->foreignKeyExists('cosa','fk'))),self::R_INFO); } }
