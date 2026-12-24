<?php require_once 'SistemaFCE/modulo/BaseAdminMod.class.php';
class CosaForm extends BaseForm { protected function addElements(){ parent::addElements(); $this->addElement('hidden','id'); $this->addElement('text','nombre','Nombre',array('maxlength'=>50)); $this->addElement('text','cantidad','Cantidad'); $this->addElement('text','precio','Precio');
 $o=array(''=>'-'); foreach(DaoTipo::getInstance()->findBy() as $t) $o[$t->getId()]=$t->getNombre(); $this->addElement('select','idTipo','Tipo',$o); $this->addElement('submit','guardar','Guardar'); }
 protected function addRules(){ $this->addRule('nombre','Falta el nombre','required'); $this->addRule('cantidad','Cantidad no es un número','numeric'); } }
class CosaMod extends BaseAdminMod { function __construct(){ foreach(array('Nombre'=>'nombre','Cantidad'=>'cantidad','Precio'=>'precio','Tipo'=>'tipo') as $l=>$p) $this->columnsList[$l]=$p; parent::__construct(null,DaoCosa::getInstance()); $this->setTitulo('Cosas'); }
 function getForm(){ if(!$this->_form) $this->_form=new CosaForm(); return $this->_form; }
 protected function info($req){ echo 'info publica'; } }
