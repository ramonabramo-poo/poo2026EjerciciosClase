<?php
// declaro e inicializo las variables
$edad = 0;
$edad1 = 0;

// entradas
$edad = 25;

$edad1 = &$edad; // asigno la referencia de $edad a $edad1

$edad = 26;

echo "Edad: $edad, Edad1: $edad1 <br>";
echo "Edad: {$edad}, Edad1: {$edad1} <br>";
?>

<div>
    <p>Edad: <?= $edad ?>, Edad1: <?= $edad1 ?> </p>
</div>