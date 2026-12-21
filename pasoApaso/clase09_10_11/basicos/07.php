<?php
// crear una salida como la siguiente
// *
// **
// ***
// ****
// *****

function triangulo(int $pisos): string
{
    ob_start();
    for ($fila = 1; $fila <= $pisos; $fila++) {
        for ($columna = 1; $columna <= $fila; $columna++) {
            echo "*";
        }
        echo "<br>";
    }
    return ob_get_clean();
}

function triangulo1(int $pisos): string
{
    $salida = '';
    for ($fila = 1; $fila <= $pisos; $fila++) {
        for ($columna = 1; $columna <= $fila; $columna++) {
            $salida .= "*";
        }
        $salida .= "<br>";
    }
    return $salida;
}

function triangulo2(int $pisos): string
{
    $salida = '';
    for ($fila = 1; $fila <= $pisos; $fila++) {
        $piso = join('', array_fill(0, $fila, '*'));
        $salida .= "{$piso}<br>";
    }
    return $salida;
}

function triangulo3(int $pisos): string
{
    $salida = '';
    $salida = array_map(function (int $fila): string {
        return implode('', array_fill(0, $fila, '*'));
    }, range(1, $pisos));
    return implode('<br>', $salida) . '<br>';
}


// como dato tendremos el numero de filas
$filas = 5;

?>

<?= triangulo3($filas) ?>