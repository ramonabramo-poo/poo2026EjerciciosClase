<?php

$colores = [
    'rojo',
    'verde',
    'azul'
];


// opcion 1
// $colores1 = $colores;
// array_push($colores1, 'negro');

// opcion 2
$colores1 = [...$colores, 'negro'];

// opcion 3
// $colores1 = array_merge($colores, ['negro']);

var_dump($colores);
var_dump($colores1);
