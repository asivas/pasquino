<?php require_once 'auth/mdb2IdAuth.class.php'; class MiAuth extends Mdb2IdAuth { protected $dbms='mysqli';
function __construct(){ $this->dbHost=Configuracion::getDbHost(); $this->dbName=Configuracion::getDbName(); $this->dbUser=Configuracion::getDbUser(); $this->dbPassword=Configuracion::getDbPassword(); $this->id_label='id'; $this->username_label='usuario'; parent::__construct('',false); } }
