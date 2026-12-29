<?php
require_once('Eq.class.php');

class EqProperty extends Eq {

    /** Nombre viejo del constructor, para las clases que llaman a parent::EqProperty() */
    function EqProperty(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad1,$nombrePropiedad2) {
        parent::__construct($nombrePropiedad1,$nombrePropiedad2);
    }
    
    function toSqlString($clase=null,$paramName=null)
    {
    	$columna = $this->buscarNombreColumna($clase,$this->propiedad);
        $columna2 = $this->buscarNombreColumna($clase,$this->valor);
        // en el valor está el nombre de la segunda propiedad por eso lo pongo sin ''
        return "{$columna} {$this->operador} {$columna2}";
    }
}
