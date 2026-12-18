<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: black;"></div>
    <div style="width: 200px; height: 50px; background-color: black;"></div>
    <div style="width: 150px; height: 50px; background-color: black;"></div>
    <div style="width: 300px; height: 50px; background-color: black;"></div>
    <div style="width: 250px; height: 50px; background-color: black;"></div>
</div>
*/

function barras1(array $anchos, int $numero): string
{
    $anchos = array_values(array_slice($anchos, 0, $numero));
    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
    for ($i = 0; $i < $numero; $i++) {
        $salida .= "<div style='width:{$anchos[$i]}; height: 50px; background-color: black;'></div>";
    }
    $salida .= '</div>';
    return $salida;
}


function barras2(array $anchos, int $numero): string
{
    $anchos = array_slice($anchos, 0, $numero);
    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
    foreach ($anchos as $ancho) {
        $salida .= "<div style='width:{$ancho}; height: 50px; background-color: black;'></div>";
    }
    $salida .= '</div>';
    return $salida;
}

function barras3(array $anchos, int $numero): string
{
    $anchos = array_values(array_slice($anchos, 0, $numero));
    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
    $anchosMapeados = array_map(
        fn($ancho) => "<div style='width:{$ancho}; height: 50px; background-color: black;'></div>",
        $anchos
    );

    $salida .= implode('', $anchosMapeados);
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

const NUMERO = 5;

// $salida = barras1($anchos, NUMERO);
// $salida = barras2($anchos, NUMERO);
$salida = barras3($anchos, NUMERO);



?>

<?= $salida ?>