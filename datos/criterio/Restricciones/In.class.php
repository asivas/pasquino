<?php
require_once('datos/criterio/Restriccion.class.php');

class In extends Restriccion {

    /** Nombre viejo del constructor, para las clases que llaman a parent::In() */
    function In(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad,$valores) {
        parent::__construct($nombrePropiedad,$valores);
    }
    
    /**
     * Si los valores son un texto se toma como SQL (una subconsulta o una lista ya armada): nunca pasarle ahi datos
     * de un request. Los de un arreglo siempre se escapan.
     */
    private function _getListaIn($escapar=true)
    {
    	$listaIn = "";
    	if(is_string($this->valor))
    		$listaIn = $this->valor;
    	else
	        foreach($this->valor as $v)
	        {
	            if(!empty($listaIn)) $listaIn .= ",";
	            
	            if(is_string($v))
	                $v = $escapar ? self::literal($v) : "'{$v}'"; 
	            
	            $listaIn .= $v; 
	        }
        return $listaIn;
    }
    
    function toSqlString($clase=null,$paramName=null)
    {
    	$listaIn = $this->_getListaIn();
        $columna = $this->buscarNombreColumna($clase,$this->propiedad);
        return "{$columna} IN ($listaIn)";
    }
    
    function toString()
    {
        $listaIn = $this->_getListaIn(false);
        return "{$this->propiedad} está en la lista ($listaIn)";
    }
    
    function toArray(){
        $valores = array();
        foreach($this->valor as $v)
        {
            $valores[] = $v;
        }
        return array($this->operador=>array($this->propiedad,$valores));
    }
}