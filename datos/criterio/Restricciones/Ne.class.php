<?php
require_once('datos/criterio/Restriccion.class.php');

class Ne extends Restriccion {

    /** Nombre viejo del constructor, para las clases que llaman a parent::Ne() */
    function Ne(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad,$valor) {
        parent::__construct($nombrePropiedad,$valor);
        $this->operador = "<>";
        $this->operadorH = "es distinto de";
    }
}
