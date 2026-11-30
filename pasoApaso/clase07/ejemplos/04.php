<?php

// declarar e inicializar
$alumnos = [];
$numeroElementos = 0;

var_dump($alumnos);

$numeroElementos = count($alumnos);

echo "Numero de elementos: {$numeroElementos}<br>";

// entradas
$alumnos = ['Juan', 'María', 'Pedro'];

var_dump($alumnos);

$numeroElementos = count($alumnos);
echo "Numero de elementos: {$numeroElementos}<br>";

// añadir dos nuevos alumnos
// realizo un push (añado al final) directamente
$alumnos[] = 'Ana';
$alumnos[] = 'Luis';

var_dump($alumnos);

$numeroElementos = count($alumnos);
echo "Numero de elementos: {$numeroElementos}<br>";

// añadir 2 alumnos mas
// utilizar la funcion array_push
$numeroElementos = array_push($alumnos, 'Silvia', 'Carlos');

var_dump($alumnos);
echo "Numero de elementos: {$numeroElementos}<br>";
