<?php
/**
 * Diferencias aceptadas entre devel (5.6) y esta rama. Cada una lleva su motivo y el resultado exacto
 * que se espera en PHP 8: si da otra cosa, el comparador falla igual.
 *   'caso' => array('motivo' => '...', 'esperado' => '...')
 */
$vacio = 'PHP 8 cambió la comparación entre número y texto: {if $c == ""} con $c = 0 era verdadero y ahora es falso. '
    . 'Depende de cada plantilla (cola de decisiones, 2).';
return array(
    'smarty2' => array('motivo' => $vacio, 'esperado' => '"Hola ñANDU [1][2]F" [cod 0]'),
    'smarty3' => array('motivo' => $vacio, 'esperado' => '"Hola ÑANDU [1][2]F" [cod 0]'),
);
