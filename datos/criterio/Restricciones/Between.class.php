<?php
require_once('datos/criterio/Restriccion.class.php');

class Between extends Restriccion {
    
    private $valor2;
    
    /** Nombre viejo del constructor, para las clases que llaman a parent::Between() */
    function Between(...$args) { self::__construct(...$args); }

    function __construct($nombreProp,$valor1,$valor2=null) {
        $this->propiedad = $nombreProp;
        $this->valor     = $valor1;
        $this->valor2    = $valor2;
        $this->operador  = "BETWEEN"; 
        $this->operadorH = " entre ";
    }
    
    function toSqlString($clase=null,$paramNameMin=null,$paramNameMax= null)
    {
    	$columna = $this->buscarNombreColumna($clase,$this->propiedad);
    	
    	$sqlString = "{$columna} {$this->operador} ".self::literal((string)$this->valor)." AND ".self::literal((string)$this->valor2);    	
    	if(isset($paramNameMin,$paramNameMax))
    		$sqlString = "{$columna} {$this->operador} :{$paramNameMin} AND :{$paramNameMax}";
        
    	return $sqlString; 
    }
    
    function toString()
    {
        return "{$this->propiedad} {$this->operadorH} '{$this->valor}' y '{$this->valor2}'"; 
    }
    
    function toArray(){
        
        return array($this->operador=>array($this->propiedad,array($this->valor,$this->valor2)));
    }
    
    function getValorMin() {
    	return $this->valor;
    }
    
    function getValorMax() {
    	return $this->valor2;
    }
}