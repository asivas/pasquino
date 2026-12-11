<?php
require_once('Eq.class.php');

class IsEmpty extends Eq {

    function __construct($nombrePropiedad) {
        parent::__construct($nombrePropiedad,null);
    }
    
    function toString()
    {
    	return "{$this->propiedad} es vacio";
    }
    
    function toArray()
    {
    	return array("EMPTY"=>$this->propiedad);
    }
}
