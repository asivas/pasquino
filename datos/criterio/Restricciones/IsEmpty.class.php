<?php
require_once('Eq.class.php');

class IsEmpty extends Eq {

    /** Nombre viejo del constructor, para las clases que llaman a parent::IsEmpty() */
    function IsEmpty(...$args) { self::__construct(...$args); }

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
