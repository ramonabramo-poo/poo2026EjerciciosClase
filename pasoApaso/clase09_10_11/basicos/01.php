<?php
// imprimir numeros del 1 al 10 con for

// declarar constantes y variables
const INICIO = 1;
const FIN = 10;

$salida = ''; // el acumulador es un string
$salida1 = []; // el acumulador es un array

for ($i = INICIO; $i <= FIN; $i++) {
    $salida .= "{$i}, ";
    $salida1[] = $i;
}

?>

<div>
    <?= $salida ?>
</div>

<div>
    <?= implode(', ', $salida1) ?>
</div>