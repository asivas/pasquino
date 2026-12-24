<?php
return array(
    'inyeccion-eq'=>function(){return count(dao()->findBy(por(Restricciones::eq('nombre',"nadie' OR '1'='1"))));},
    'inyeccion-in'=>function(){return count(dao()->findBy(por(Restricciones::in('nombre',array("nadie') OR ('1'='1")))));},
    'inyeccion-id'=>function(){return l(array(dao()->findById("99' OR '1'='1")));},
    'comilla'=>function(){return l(dao()->findBy(por(Restricciones::eq('nombre',"o'hara"))));},
    'signo-pregunta'=>function(){return l(dao()->findBy(por(Restricciones::eq('nota','y?'))));},
);
