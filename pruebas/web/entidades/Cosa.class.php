<?php class Cosa extends Entidad { protected $id; protected $nombre; protected $cantidad; protected $precio; protected $idTipo;
function getId(){return $this->id;} function setId($v){$this->id=$v;} function getNombre(){return $this->nombre;} function setNombre($v){$this->nombre=$v;}
function getCantidad(){return $this->cantidad;} function setCantidad($v){$this->cantidad=$v;} function getPrecio(){return $this->precio;} function setPrecio($v){$this->precio=$v;}
function getIdTipo(){return $this->idTipo;} function setIdTipo($v){$this->idTipo=$v;} function getTipo(){ $t=$this->getEntidadRelacionada($this->idTipo,'Tipo'); return $t?$t->getNombre():''; } }
