<?php
require_once('datos/criterio/Restriccion.class.php');
require_once('datos/criterio/Criterio.class.php');

class Not extends Restriccion {
    
    private $_restriccion;
    
    /** Nombre viejo del constructor, para las clases que llaman a parent::Not() */
    function Not(...$args) { self::__construct(...$args); }

    function __construct($restriccion) {
        $this->_restriccion = $restriccion; 
    }
    
    function toSqlString($clase=null,$paramName=null)
    {
    	$slqANegar = "";
        
        if(is_a($this->_restriccion,'Restriccion'))
            $slqANegar = $this->_restriccion->toSqlString();
        elseif(is_a($this->_restriccion,'Criterio'))
            $slqANegar = $this->_restriccion->getCondicion();
        
        return " NOT (".$slqANegar.")";
    }
    
    function toString()
    {
    	$aNegar = $this->_restriccion->toString();
        
        return " no cumple (".$aNegar.")";
    }
    
    function toArray()
    {
        return array("NOT"=>$this->_restriccion->toArray());
    }
}
