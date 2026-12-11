<?php
require_once('datos/criterio/Criterio.class.php');

class Conjuncion extends Criterio{

    function __construct($expresion1,$expresion2) 
    {
        parent::__construct();
        $this->_expresiones[] = $expresion1;
        $this->_expresiones[] = $expresion2;
    }
}
