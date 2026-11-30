<?php

// inicializo

$alumnos = [
    'jose' => 'blanco'
];

var_dump($alumnos);

// entradas

$alumnos['ana'] = 'rojo';
$alumnos['juan'] = 'verde';

var_dump($alumnos);

// introduzco 2 alumnas mas

$alumnos = array_merge($alumnos, [
    'maria' => 'azul',
    'luis' => 'amarillo'
]);

var_dump($alumnos);

// introducir dos alumnos mas
$alumnos = [
    ...$alumnos,
    'pedro' => 'negro',
    'silvia' => 'blanco'
];

var_dump($alumnos);
