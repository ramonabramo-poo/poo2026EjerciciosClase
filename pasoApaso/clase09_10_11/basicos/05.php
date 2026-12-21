<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos y los colores cogerlos del array colores

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: red;"></div>
    <div style="width: 200px; height: 50px; background-color: blue;"></div>
    <div style="width: 150px; height: 50px; background-color: green;"></div>
    <div style="width: 300px; height: 50px; background-color: yellow;"></div>
    <div style="width: 250px; height: 50px; background-color: purple;"></div>
</div>
*/

function  barras1(array $colores, array $anchos, int $numero): string
{
    $colores = array_values($colores);
    $anchos = array_values($anchos);

    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';

    for ($c = 0; $c < $numero; $c++) {
        $salida .= "<div style='width: {$anchos[$c]}; height: 50px; background-color: {$colores[$c]};'></div>";
    }
    $salida .= '</div>';
    return $salida;
}

function barras2(array $colores, array $anchos, int $numero): string
{
    $colores = array_values(array_slice($colores, 0, $numero));
    $anchos = array_values(array_slice($anchos, 0, $numero));

    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
    foreach ($colores as $indice => $color) {
        $salida .= "<div style='width: {$anchos[$indice]}; height: 50px; background-color: {$color};'></div>";
    }
    $salida .= '</div>';
    return $salida;
}

function barras3(array $colores, array $anchos, int $numero): string
{
    $colores = array_values(array_slice($colores, 0, $numero));
    $anchos = array_values(array_slice($anchos, 0, $numero));

    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
    $salida .= implode('', array_map(function ($color, $ancho) {
        return "<div style='width: {$ancho}; height: 50px; background-color: {$color};'></div>";
    }, $colores, $anchos));
    $salida .= '</div>';
    return $salida;
}

$anchos = [
    '100px',
    '200px',
    '150px',
    '300px',
    '250px',
    '120px',
    '180px',
    '220px',
    '160px',
];

$colores = [
    'red',
    'blue',
    'green',
    'yellow',
    'purple',
    'orange',
    'pink',
    'brown',
    'gray',
];



const NUMERO = 5;

// $salida = barras1($colores, $anchos, NUMERO);
$salida = barras2($colores, $anchos, NUMERO);

?>
<?= $salida ?>
