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



$salida = (function (array $anchos, int $numeroElementos): string {
    // me quedo con los primeros NUMERO elementos del array
    $anchos = array_slice($anchos, 0, $numeroElementos);

    $salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
    foreach ($anchos as $ancho) {
        $salida .= "<div style='width:{$ancho}; height: 50px; background-color: black;'></div>";
    }
    $salida .= '</div>';
    return $salida;
})($anchos, NUMERO);


?>

<?= $salida ?>