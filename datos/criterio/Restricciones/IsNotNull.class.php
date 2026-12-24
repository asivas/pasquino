<?php
require_once('datos/criterio/Restriccion.class.php');

class IsNotNull extends Restriccion {

    /** Nombre viejo del constructor, para las clases que llaman a parent::IsNotNull() */
    function IsNotNull(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad) {
        parent::__construct($nombrePropiedad,null);
        $this->operador = "IS NOT NULL";
    }
    
    function toSqlString($clase=null,$paramName=null)
    {
    	$columna = $this->buscarNombreColumna($clase,$this->propiedad);
        return "{$columna} {$this->operador}";
    }
    
    function toString()
    {
        return "{$this->propiedad} no es NULL";
    }
    
    function toArray()
    {
        return array("ISNOTNULL"=>$this->propiedad);
    }
}
