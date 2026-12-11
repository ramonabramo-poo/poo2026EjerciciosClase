<?php
// introducir dos numeros e indicar cual de ellos es mayor

function comparar($numero1, $numero2)
{
    $salida = '';
    if ($numero1 > $numero2) {
        $salida = "El numero 1 vale {$numero1} y es mayor que el numero 2 que vale {$numero2}";
    } else {
        $salida = "El numero 2 vale {$numero2} y es mayor que el numero 1 que vale {$numero1}";
    }
    return $salida;
}

$numero1 = 0;
$numero2 = 0;
$salida = '';
$titulo = '';


$numero1 = 10;
$numero2 = 20;

$salida = comparar($numero1, $numero2);

$titulo = 'Comparar dos números';
include 'views/resultado.php';
