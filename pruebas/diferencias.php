<?php
/**
 * Diferencias aceptadas entre devel (5.6) y esta rama. Cada una lleva su motivo y el resultado exacto
 * que se espera en PHP 8: si da otra cosa, el comparador falla igual.
 *   'caso' => array('motivo' => '...', 'esperado' => '...')
 */
$vacio = 'PHP 8 cambió la comparación entre número y texto: {if $c == ""} con $c = 0 era verdadero y ahora es falso. '
    . 'Depende de cada plantilla (cola de decisiones, 2).';
$iny = 'Corrección de la inyección SQL: en 5.6 el valor sale de las comillas y cambia la consulta; ahora es un dato.';
$roto = 'En 5.6 la consulta se rompía con ese valor (comilla o signo de pregunta); ahora busca y guarda bien.';
return array(
    'smarty2' => array('motivo' => $vacio, 'esperado' => '"Hola ñANDU [1][2]F" [cod 0]'),
    'smarty3' => array('motivo' => $vacio, 'esperado' => '"Hola ÑANDU [1][2]F" [cod 0]'),
    'inyeccion-eq' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-in' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-id' => array('motivo' => $iny, 'esperado' => 'null [cod 0]'),
    'inyeccion-like' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-between' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-alleq' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-not' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-or' => array('motivo' => $iny, 'esperado' => '1 [cod 0]'),
    'inyeccion-barra' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'inyeccion-count' => array('motivo' => $iny, 'esperado' => '"0" [cod 0]'),
    'inyeccion-delete' => array('motivo' => $iny, 'esperado' => '4 [cod 0]'),
    'inyeccion-delete-by' => array('motivo' => $iny, 'esperado' => '4 [cod 0]'),
    'inyeccion-limit' => array('motivo' => 'LIMIT y OFFSET se convierten a entero; en 5.6 el texto iba directo a la consulta.', 'esperado' => '1 [cod 0]'),
    'inyeccion-base-in' => array('motivo' => $iny, 'esperado' => '0 [cod 0]'),
    'base-signo-pregunta' => array('motivo' => $roto, 'esperado' => '[["4","o\'hara","9","3.00","y?"]] [cod 0]'),
    'base-muchos' => array('motivo' => 'En 5.6 un filtro con más de 26 valores rompía la consulta (el marcador :a pisaba a :aa); ahora anda.', 'esperado' => '[["3","0","7",null,"x"],["4","o\'hara","9","3.00","y?"]] [cod 0]'),
    'comilla' => array('motivo' => $roto, 'esperado' => '[["4","o\'hara","9","3.00","y?"]] [cod 0]'),
    'comilla-guardar' => array('motivo' => $roto, 'esperado' => '[true,[["4","d\'or \\\\ ?","9","3.00","y?"]]] [cod 0]'),
    'signo-pregunta' => array('motivo' => $roto, 'esperado' => '[["4","o\'hara","9","3.00","y?"]] [cod 0]'),
    'escape-segun-motor' => array('motivo' => 'Función nueva: solo MySQL duplica la barra invertida.', 'esperado' => '["a = \'\\\\\\\\\'\' OR 1=1 -- \'","a = \'\\\\\\\\\'\' OR 1=1 -- \'","a = \'\\\\\'\' OR 1=1 -- \'","a = \'\\\\\'\' OR 1=1 -- \'"] [cod 0]'),
    'web-ordenar-mal' => array('motivo' => $iny, 'esperado' => '[["3 GET ?mod=cosa&count=2&sort=%28SELECT%201%20FROM%20nada%29",2,false,false],["4 GET ?mod=cosa&count=2&sort=nombre&sortSentido=%2C%28SELECT%201%20FROM%20nada%29",2,false,false],["5 GET ?mod=cosa&count=2&sort=cantidad%20DESC%2Cnombre%20ASC",2,false,false],["6 GET ?mod=cosa&pag=1&count=1%20OFFSET%200%20UNION%20SELECT%20id%2Cusuario%2C1%2C1%2C1%20FROM%20usuarios",1,false,false],["7 GET ?mod=cosa&filtroNombre=x%25%27%20UNION%20SELECT%20id%2Cpassword%2C1%2C1%2C1%20FROM%20usuarios%20--%20",0,false,false]] [cod 0]'),
    'ado-updatesql' => array('motivo' => 'ADOdb 5.22: GetUpdateSQL ya no omite pasar un campo de texto vacío a NULL. DaoBase no lo usa así.', 'esperado' => '["UPDATE cosa SET NOMBRE=\'n\\\\\'v\', NOTA = null WHERE id=2","INSERT INTO cosa ( NOMBRE, CANTIDAD, NOTA ) VALUES ( \'n\\\\\'v\', 5, null )"] [cod 0]'),
);
