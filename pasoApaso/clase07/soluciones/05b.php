<?php

$tiposDatos = [
    7,
    7.0,
    "7",
    "7.0",
    true,
    [0],
    null
];

var_dump($tiposDatos);
echo "0: " . gettype($tiposDatos[0]) . "<br>";
echo "1: " . gettype($tiposDatos[1]) . "<br>";
echo "2: " . gettype($tiposDatos[2]) . "<br>";
echo "3: " . gettype($tiposDatos[3]) . "<br>";
echo "4: " . gettype($tiposDatos[4]) . "<br>";
echo "5: " . gettype($tiposDatos[5]) . "<br>";
echo "6" . gettype($tiposDatos[6]) . "<br>";

foreach ($tiposDatos as $indice => $valor) {
    $tipo = gettype($valor);
    echo "{$indice}: {$tipo}<br>";
}
