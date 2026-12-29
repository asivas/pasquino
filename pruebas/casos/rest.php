<?php
return array(
    'rest-lista'=>function(){ require_once 'SistemaFCE/modulo/RESTMod.class.php'; dao(); if(!class_exists('CosaREST')) eval('class CosaREST extends RESTMod{ function __construct(){} function getNombreRecurso(){return "Cosa";} }'); $m=new CosaREST(); return $m->lista(null,array('nombre'=>'*a*','sort(-nombre)'=>''));},
);
