<?php

class Restriccion{
    
    protected $operador;
    protected $propiedad;
    protected $valor;
    
    protected $operadorH;
    
    public function getOperador()
    {
    	return $this->operador;
    }
    
    public function getPropiedad()
    {
    	return $this->propiedad;
    }
    
    public function getValor()
    {
    	return $this->valor;
    }
    
    /** Nombre viejo del constructor, para las clases que llaman a parent::Restriccion() */
    function Restriccion(...$args) { self::__construct(...$args); }

    function __construct($nombrePropiedad,$valor) {
        $this->propiedad = $nombrePropiedad;
        $this->valor = $valor;   
    }
    
    protected function buscarNombreColumna($clase,$nombrePropiedad)
    {
    	if(!empty($clase))
        {
            $m = Configuracion::getMappingClase($clase);
            $mc = $m->clase;
            $propiedades = $m->propiedad;
            if(is_array($propiedades))
            foreach($propiedades as $prop)
            {
                $nombreProp = (string)$prop['nombre'];
                if($nombreProp == $nombrePropiedad)
                    return (string)$prop['columna'];
            }
        }
        return $nombrePropiedad;
    }  
    
    /**
     * Motor de la base (databaseType de ADOdb) para la que se arma el SQL; lo indica DaoBase.
     * Sin indicar, se usa el del data-source predeterminado.
     */
    public static $motor = null;

    /**
     * Escribe un valor como literal de SQL. Los textos van entre comillas y escapados: nunca pueden salir del literal.
     * Los numeros van sin comillas, como siempre.
     */
    public static function literal($valor)
    {
        if(is_bool($valor)) return $valor ? '1' : '0';
        if(!is_string($valor)) return $valor;

        $motor = self::$motor;
        if(!isset($motor))
            $motor = class_exists('Configuracion',false) && Configuracion::getSystemRootDir()!=null ? Configuracion::getDBMS() : 'mysqli';
        // solo MySQL usa la barra como escape; '' vale en todos los motores
        if(stripos($motor,'mysql')!==false)
            $valor = str_replace('\\','\\\\',$valor);
        return "'".str_replace("'","''",$valor)."'";
    }

    function toSqlString($clase=null,$paramName=null)
    {
        $val = self::literal($this->valor);

        $columna = $this->buscarNombreColumna($clase,$this->propiedad); 
    	if(strpos($columna,' ')!==false && $columna!=$this->propiedad)
    		$columna = "`{$columna}`";
    	
    	$sqlString = "{$columna} {$this->operador} {$val}";
    	if(isset($paramName))
    		$sqlString = "{$columna} {$this->operador} :{$paramName}";
        
    	return $sqlString;	
    }
    
    function toString()
    {
    	return "{$this->propiedad} {$this->operadorH} {$this->valor}";
    }
    
    function toArray(){
    	return array($this->operador=>array($this->propiedad,$this->valor));
    }
    
    function toArraySerialize()
	{
		return array(get_class($this)=>array($this->propiedad,$this->valor));
	}
	
	static function fromArraySerialize($array)
	{
		$clase = key($array);
		include_once('datos/criterio/Restricciones/'.$clase.'.class.php');
		
		if($clase == 'AllEq' || $clase == 'IsEmpty' || $clase == 'IsNotEmpty' 
		|| $clase == 'IsNull' || $clase == 'IsNotNull' || $clase == 'Not') 
		{
			$obj = new $clase($array[key($array)][0]);
		}
		else
		{
			$obj = new $clase($array[key($array)][0],$array[key($array)][1]);
		}
		
		return $obj;
	}
}
