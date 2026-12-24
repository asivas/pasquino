<?php
/**
 * Inyección SQL. En 5.6 estos casos inyectan o rompen la consulta; en esta rama el valor es siempre un dato.
 * Las diferencias están declaradas una por una en diferencias.php.
 */
$ATAQUE = "nadie' OR '1'='1";
/** DAO con consulta base propia (baseFindBySQL), que en 5.6 iba por otro camino. */
function daoBase() { $d = dao(); eval('class DaoCosaBase extends DaoCosa { protected $baseFindBySQL = "SELECT * FROM cosa c WHERE c.id < 100"; protected function loadMapping() { $m = Configuracion::getMappingClase("Cosa"); $this->_xmlMapping = $m->clase; $this->_pathEntidad = "entidades/Cosa.class.php"; return $m->clase; } }'); return new DaoCosaBase(); }
function n($r) { return count(dao()->findBy(por($r))); }
return array(
    'inyeccion-eq' => function () use ($ATAQUE) { return n(Restricciones::eq('nombre', $ATAQUE)); },
    'inyeccion-in' => function () { return n(Restricciones::in('nombre', array("nadie') OR ('1'='1"))); },
    'inyeccion-id' => function () { $e = dao()->findById("99' OR '1'='1"); return $e ? $e->getNombre() : null; },
    'inyeccion-like' => function () use ($ATAQUE) { return n(Restricciones::like('nombre', $ATAQUE)); },
    'inyeccion-between' => function () { return n(Restricciones::between('nombre', 'zz', "zz' OR '1'='1")); },
    'inyeccion-alleq' => function () use ($ATAQUE) { return n(Restricciones::allEq(array('nombre' => $ATAQUE))); },
    'inyeccion-not' => function () { return n(Restricciones::not(Restricciones::ne('nombre', "ana' AND '1'='2"))); },
    'inyeccion-or' => function () use ($ATAQUE) { $c = new Criterio(); $d = $c->disjuncion(); $d->add(Restricciones::eq('nombre', 'ana'))->add(Restricciones::eq('nota', $ATAQUE)); return count(dao()->findBy($d)); },
    'inyeccion-barra' => function () { return n(Restricciones::allEq(array('nombre' => '\\', 'nota' => ' OR 1=1 -- '))); },
    'inyeccion-count' => function () use ($ATAQUE) { return dao()->count(por(Restricciones::eq('nombre', $ATAQUE))); },
    'inyeccion-delete' => function () { $d = dao(); $d->deletePorId("99' OR '1'='1"); return count($d->findBy()); },
    'inyeccion-delete-by' => function () use ($ATAQUE) { $d = dao(); $d->deleteBy(por(Restricciones::eq('nombre', $ATAQUE))); return count($d->findBy()); },
    'inyeccion-limit' => function () { return count(dao()->findBy(null, 'id', '1 OFFSET 0 UNION SELECT 1,2,3,4,5', 0)); },
    'inyeccion-base-in' => function () { return count(daoBase()->findBy(por(Restricciones::in('nombre', array("nadie') OR ('1'='1"))))); },
    'base-signo-pregunta' => function () { $c = por(Restricciones::in('nota', array('y?'))); $c->add(Restricciones::gt('cantidad', 0)); return l(daoBase()->findBy($c)); },
    'base-comilla' => function () { return l(daoBase()->findBy(por(Restricciones::eq('nombre', "o'hara")))); },
    'base-muchos' => function () { $c = new Criterio(); for ($i = 0; $i < 30; $i++) $c->add(Restricciones::gt('cantidad', $i % 6)); return l(daoBase()->findBy($c)); },
    'base-mezcla' => function () { $c = por(Restricciones::eq('nombre', 'beto')); $o = new Criterio(); $o = $o->disjuncion(); $o->add(Restricciones::between('cantidad', 1, 6))->add(Restricciones::like('nota', ':a%')); $d = daoBase(); return array(l($d->findBy($c->add($o))), $d->count($c)); },
    'base-false' => function () { return l(daoBase()->findBy(por(Restricciones::eq('cantidad', false)))); },
    'comilla' => function () { return l(dao()->findBy(por(Restricciones::eq('nombre', "o'hara")))); },
    'comilla-guardar' => function () { $d = dao(); $e = $d->findFirst(por(Restricciones::eq('id', 4))); $e->setNombre("d'or \\ ?"); $r = $d->save($e); return array((bool)$r, l($d->findBy(por(Restricciones::eq('nombre', "d'or \\ ?"))))); },
    'signo-pregunta' => function () { return l(dao()->findBy(por(Restricciones::eq('nota', 'y?')))); },
    'in-subconsulta' => function () { $d = dao(); return array(l($d->findBy(por(Restricciones::in('id', '1,2')))), l($d->findBy(por(Restricciones::in('id', "SELECT 'x' FROM DUAL WHERE 1=2"))))); },
    'like-comodines' => function () { $d = dao(); $e = new Cosa(); $e->setNombre('50%'); $e->setCantidad(1); $d->save($e); $e = new Cosa(); $e->setNombre('50x'); $e->setCantidad(1); $d->save($e); return array(l($d->findBy(por(Restricciones::like('nombre', '50\\%')))), l($d->findBy(por(Restricciones::like('nombre', '50%'))))); },
    'escape-segun-motor' => function () { if (!property_exists('Restriccion', 'motor')) return 'sin escape'; $r = array(); foreach (array(null, 'mysqli', 'postgres7', 'oci8') as $m) { Restriccion::$motor = $m; $r[] = Restricciones::eq('a', "\\' OR 1=1 -- ")->toSqlString(); } return $r; },
    'fecha-utf8' => function () { $c = new Criterio(); $c->add(Restricciones::eq('a', 'ñandú 日本'))->add(Restricciones::ge('f', '2026-12-24 10:00:00'))->add(Restricciones::eq('g', 1.5))->add(Restricciones::in('h', array(1, '2', 3.5))); return $c->getCondicion(); },
);
