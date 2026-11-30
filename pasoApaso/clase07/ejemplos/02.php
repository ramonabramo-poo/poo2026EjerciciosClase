<?php
// declaro e inicializo la variable

// variables que almacenan la ciudades 
$ciudad = '';
$miCiudad = '';


// entradas
$ciudad = 'Santander';

echo "Ciudad:{$ciudad}<br>";

$ciudad = 'Laredo';

echo "Ciudad:{$ciudad}<br>";

// almacenar mi ciudad sin perder la ciudad anterior en la variable $ciudad
$miCiudad = 'Torrelavega';

echo "Mi ciudad:{$miCiudad}<br>";

?>

<div>
    <ul>
        <li>Ciudad: <?= $ciudad ?></li>
        <li>Mi ciudad: <?= $miCiudad ?></li>
    </ul>
</div>