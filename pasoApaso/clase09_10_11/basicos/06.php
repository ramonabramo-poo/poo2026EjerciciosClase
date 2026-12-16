<?php
// realizar la tabla de multiplicar del 1 al 10 de los numeros del 1 al 5 

$numero = 0;
const INICIO = 1;
const FIN = 10;
const NUMERO_INICIAL = 1;
const NUMERO_FINAL = 5;

ob_start();
for ($i = INICIO; $i <= FIN; $i++) {
    for ($j = NUMERO_INICIAL; $j <= NUMERO_FINAL; $j++) {
        echo $i . ' x ' . $j . ' = ' . ($i * $j) . '<br>';
    }
    echo '<hr>';
}

$output = ob_get_clean();
echo $output;

echo "fin del programa";
