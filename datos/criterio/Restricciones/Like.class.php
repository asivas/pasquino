<?php
require_once('datos/criterio/Restriccion.class.php');

class Like extends Restriccion{

    function __construct($nombrePropiedad,$valor) {
        parent::__construct($nombrePropiedad,$valor);
        $this->operador = "LIKE";
        $this->operadorH = "es parecido a";
    }
}