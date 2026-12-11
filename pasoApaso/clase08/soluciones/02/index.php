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
$config = [
    'layout' => 'layout',
    'view' => ''
];


// mostrar el resultado porque has pulsado el botón enviar
if (isset($_GET['enviar'])) {
    $config['view'] = 'salida';
    $numero1 = $_GET['numero1'];
    $numero2 = $_GET['numero2'];
    $salida = comparar($numero1, $numero2);
} else {
    $config['view'] = 'formulario';
    $salida = 'Por favor, introduce dos numeros';
}

include "views/{$config['layout']}.php";
