<?php
return array(
    'todos'=>function(){return l(dao()->findBy());},
    'eq'=>function(){return l(dao()->findBy(por(Restricciones::eq('nombre','ana'))));},
    'eq-entero'=>function(){return l(dao()->findBy(por(Restricciones::eq('cantidad',5))));},
    'eq-cero'=>function(){return l(dao()->findBy(por(Restricciones::eq('cantidad',0))));},
    'like-orden-limit'=>function(){return l(dao()->findBy(por(Restricciones::like('nombre','%a%')),'nombre DESC',1,1));},
    'between-in-null'=>function(){$c=new Criterio();$c->add(Restricciones::between('cantidad',1,8))->add(Restricciones::in('id',array(2,3)))->add(Restricciones::isNotNull('nota'));return l(dao()->findBy($c));},
    'or-anidado'=>function(){$c=new Criterio();$d=$c->disjuncion();$d->add(Restricciones::eq('id',1))->add(Restricciones::not(Restricciones::gt('cantidad',0)))->add(Restricciones::isNull('precio'));return array($d->getCondicion('Cosa'),l(dao()->findBy($d)));},
    'criterio-textos'=>function(){$c=new Criterio();$c->add(Restricciones::eq('a','x'))->add(Restricciones::in('b',array(1,'z')))->add(Restricciones::between('c',1,2));return array($c->toArray(),bin2hex($c->toString()),$c->serialize()===Criterio::unserialize($c->serialize())->serialize());},
);
