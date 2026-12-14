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

function calcularDescuento4(float $precio): int
{
    $salida = match (true) {
        ($precio < 100) => 0,
        ($precio >= 100 && $precio < 200) => 10,
        ($precio >= 200 && $precio < 300) => 20,
        default => 30
    };
    return $salida;
}

$precio = 300;
$descuento = calcularDescuento($precio);
echo "{$descuento}<br>";

$descuento = calcularDescuentoReturn($precio);
echo "{$descuento}<br>";
$descuento = calcularDescuento1($precio);
echo "{$descuento}<br>";
$descuento = calcularDescuento2($precio);
echo "{$descuento}<br>";
$descuento = calcularDescuento3($precio);
echo "{$descuento}<br>";
$descuento = calcularDescuento4($precio);
echo "{$descuento}<br>";
