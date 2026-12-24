<?php
require_once('Ne.class.php');

class IsNotEmpty extends Ne {

    /** Nombre viejo del constructor, para las clases que llaman a parent::IsNotEmpty() */
    function IsNotEmpty(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad) {
        parent::__construct($nombrePropiedad,null);
    }
    
    function toString()
    {
        return "{$this->propiedad} no es vacio";
    }
    
    function toArray()
    {
        return array("NOTEMPTY"=>$this->propiedad);
    }
}