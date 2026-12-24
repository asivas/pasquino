<?php class MisPropiedades { static function db(){ return new mysqli(Configuracion::getDbHost(),Configuracion::getDbUser(),Configuracion::getDbPassword(),Configuracion::getDbName()); }
static function getPropertyValue($k,$d=null){ $r=self::db()->query("SELECT v FROM prop WHERE k='$k'")->fetch_row(); return $r?$r[0]:$d; }
static function setPropertyValue($k,$v){ return self::db()->query("REPLACE INTO prop VALUES('$k','$v')"); } }
