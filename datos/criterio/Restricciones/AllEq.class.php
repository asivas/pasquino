<?php
require_once('datos/criterio/Restriccion.class.php');

class AllEq extends Restriccion {
    
    private $_nombresValores;
    
    /** Nombre viejo del constructor, para las clases que llaman a parent::AllEq() */
    function AllEq(...$args) { self::__construct(...$args); }

    function __construct($nombresValoresPropiedades) {
       $this->_nombresValores = $nombresValoresPropiedades;
       $this->operador = "=";
       $this->operadorH = " es igual a";
    }
    
    function toSqlString($clase=null,$paramName=null)
    {
    	$sql = "";
        foreach($this->_nombresValores as $nombre => $valor)
        {
        	if($sql!='') $sql .= " AND ";
            
            $columna = $this->buscarNombreColumna($clase,$nombre);
            
            $sql .= " {$columna} {$this->operador} ".self::literal((string)$valor);
        }
        return $sql;
    }
    
    function toString()
    {
        $str = "";
        foreach($this->_nombresValores as $nombre => $valor)
        {
            if($str!='') $str .= " y ";
            
            $str .= " {$nombre} {$this->operadorH} '{$valor}'";
        }
        return $str;
    }
    
    function toArray(){
        $a =  array("AND"=>array());
        foreach($this->_nombresValores as $nombre => $valor)
        {
        	$a['AND'][] = array($this->operador=>array($nombre,$valor));
        }
        return;
    }
}
