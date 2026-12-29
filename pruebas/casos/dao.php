<?php
return array(
    'findById'=>function(){$d=dao();return array(l(array($d->findById(2))),$d->findById(99));},
    'count'=>function(){return dao()->count(por(Restricciones::gt('cantidad',0)));},
    'save-insert'=>function(){$d=dao();$e=new Cosa();$e->setNombre("d'or");$e->setCantidad(3);$r=$d->save($e);return array((bool)$r,$e->getId(),l($d->findBy()),$d->getLastError());},
    'save-update'=>function(){$d=dao();$e=$d->findById(2);$e->setNombre('nuevo');$r=$d->save($e);return array((bool)$r,l($d->findBy()));},
    'save-cero-a-vacio'=>function(){$d=dao();$e=$d->findById(1);$e->setCantidad('');$r=$d->save($e);return array((bool)$r,l($d->findBy(por(Restricciones::eq('id',1)))),$d->getLastError());},
    'save-null-a-cero'=>function(){$d=dao();$e=$d->findById(3);$e->setPrecio(0);$r=$d->save($e);return array((bool)$r,l($d->findBy(por(Restricciones::eq('id',3)))));},
    'save-ceros-a-la-izquierda'=>function(){$d=dao();$e=$d->findById(3);$e->setNombre('00');$r=$d->save($e);return array((bool)$r,l($d->findBy(por(Restricciones::eq('id',3)))));},
    'delete'=>function(){$d=dao();$a=(bool)$d->deletePorId(1);$b=(bool)$d->deleteBy(por(Restricciones::eq('nombre','beto')));return array($a,$b,l($d->findBy()));},
    'sql-error'=>function(){return l(dao()->findBy(por(Restricciones::eq('no_existe',1))));},
    'entidad-serialize'=>function(){$e=new Cosa();$e->setNombre('z');$s=serialize($e);$u=unserialize($s);return array($s,$u->getNombre());},
    'dao-dos-instancias'=>function(){$d=dao();$x=new DaoCosa();unset($x);return l($d->findBy());},
    'dao-singleton'=>function(){dao();$d=DaoCosa::getInstance();return l($d->findBy());},
);
