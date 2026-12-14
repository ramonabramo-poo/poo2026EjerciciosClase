<?php

// activo chequeo estricto de tipos en las funciones
declare(strict_types=1);


// leo un precio y me debe indicar el descuento a aplicar

// los descuentos son:
// - si el precio es menor de 100, no hay descuento
// - si el precio es mayor o igual de 100 y menor de 200, 10%
// - si el precio es mayor o igual de 200 y menor de 300, 20%
// - si el precio es mayor o igual de 300, 30%

// crear una funcion llamada calcularDescuento que reciba el precio y devuelva el descuento aplicado
function calcularDescuento(float $precio): int
{
    $salida = 0;

    if ($precio < 100) {
        $salida = 0;
    } elseif ($precio >= 100 && $precio < 200) {
        $salida = 10;
    } elseif ($precio >= 200 && $precio < 300) {
        $salida = 20;
    } else {
        $salida = 30;
    }
    return $salida;
}


function calcularDescuentoReturn(float $precio): int
{
    if ($precio < 100) {
        return 0;
    } elseif ($precio >= 100 && $precio < 200) {
        return 10;
    } elseif ($precio >= 200 && $precio < 300) {
        return 20;
    } else {
        return 30;
    }
}

function calcularDescuento1(float $precio): int
{
    $salida = 0;
    switch (true) {
        case ($precio < 100):
            $salida = 0;
            break;
        case ($precio >= 100 && $precio < 200):
            $salida = 10;
            break;
        case ($precio >= 200 && $precio < 300):
            $salida = 20;
            break;
        default:
            $salida = 30;
            break;
    }
    return $salida;
}


function calcularDescuento2(float $precio): int
{
    $salida = 0;
    switch (true) {
        case ($precio < 100):
            $salida = 0;
            break;
        case ($precio < 200):
            $salida = 10;
            break;
        case ($precio < 300):
            $salida = 20;
            break;
        default:
            $salida = 30;
            break;
    }
    return $salida;
}

function calcularDescuento3(float $precio): int
{
    $salida = 0;
    if ($precio < 100) {
        $salida = 0;
    } elseif ($precio < 200) {
        $salida = 10;
    } elseif ($precio < 300) {
        $salida = 20;
    } else {
        $salida = 30;
    }
    return $salida;
}

$precio = 0;
$descuento = 0;

// si he pulsado el boton de calcular
if (isset($_GET['calcular'])) {
    $precio = (float)$_GET['precio'];
    $descuento = calcularDescuento($precio);
}




?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="get">
        <div>
            <label for="precio">Precio</label>
            <input type="number" name="precio" id="precio" required>
        </div>
        <div>
            <button type="submit" name="calcular">Calcular Descuento</button>
        </div>
    </form>
    <output>
        <?= $descuento ?>
    </output>
</body>

</html>