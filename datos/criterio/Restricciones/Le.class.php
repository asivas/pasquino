<?php
require_once('datos/criterio/Restriccion.class.php');

class Le extends Restriccion {

    /** Nombre viejo del constructor, para las clases que llaman a parent::Le() */
    function Le(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad,$valor) {
        parent::__construct($nombrePropiedad,$valor);
        $this->operador = "<=";
        $this->operadorH = "es menor o igual que";
    }
}
