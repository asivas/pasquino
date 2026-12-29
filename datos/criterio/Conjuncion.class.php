<?php
require_once('datos/criterio/Criterio.class.php');

class Conjuncion extends Criterio{

    /** Nombre viejo del constructor, para las clases que llaman a parent::Conjuncion() */
    function Conjuncion(...$args) { self::__construct(...$args); }

    function __construct($expresion1,$expresion2) 
    {
        parent::__construct();
        $this->_expresiones[] = $expresion1;
        $this->_expresiones[] = $expresion2;
    }
}
