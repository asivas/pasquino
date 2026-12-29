<?php
require_once dirname(__FILE__)."/mdb2IdAuth.class.php";

class EcontrolAuth extends Mdb2IdAuth{
    
    /** Nombre viejo del constructor, para las clases que llaman a parent::EcontrolAuth() */
    function EcontrolAuth(...$args) { self::__construct(...$args); }

    function __construct($loginFunction = "",$showLogin = false) {
        
        $this->id_label       = "id";
        $this->username_label = "DNI";
        $this->password_label = "password";
        
        $this->userTable      = "usuarios";
        
        
        $this->dbms           = "mysql";
        $this->dbHost         = "intranet.econ.unicen.edu.ar";
        $this->dbName         = "econtrol";
        $this->dbUser         = "econtrol";
        $this->dbPassword     = "enccmae";
        
        return parent::__construct($loginFunction,$showLogin); 
    }
}
