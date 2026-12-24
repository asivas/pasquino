<?php
require_once('datos/criterio/Restriccion.class.php');

class Gt extends Restriccion {

    /** Nombre viejo del constructor, para las clases que llaman a parent::Gt() */
    function Gt(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad,$valor) {
        parent::__construct($nombrePropiedad,$valor);
        $this->operador = ">";
        $this->operadorH = "es mayor que";
    }
}
