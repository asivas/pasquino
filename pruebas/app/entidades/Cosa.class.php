<?php class Cosa extends Entidad { protected $id; function getId(){return $this->id;} function setId($v){$this->id=$v;} protected $nombre; protected $cantidad; protected $precio; protected $nota;
function __call($m,$a){ $p=lcfirst(substr($m,3)); if(substr($m,0,3)=='get') return $this->$p; $this->$p=$a[0]; }
function getNombre(){return $this->nombre;} function setNombre($v){$this->nombre=$v;} function getCantidad(){return $this->cantidad;} function setCantidad($v){$this->cantidad=$v;}
function getPrecio(){return $this->precio;} function setPrecio($v){$this->precio=$v;} function getNota(){return $this->nota;} function setNota($v){$this->nota=$v;} }
