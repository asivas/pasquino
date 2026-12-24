<?php
require_once('datos/criterio/Restriccion.class.php');

class Like extends Restriccion{

    /** Nombre viejo del constructor, para las clases que llaman a parent::Like() */
    function Like(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad,$valor) {
        parent::__construct($nombrePropiedad,$valor);
        $this->operador = "LIKE";
        $this->operadorH = "es parecido a";
    }
}