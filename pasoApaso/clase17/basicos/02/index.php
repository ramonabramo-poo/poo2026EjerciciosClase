<?php

// calcular el valor mas grande del array numeros

$numeros = [
    10,
    5,
    30,
    15,
    -200,
    -50
];

// function mayor(array $datos): int
// {
//     $salida = 0;
//     $salida = array_reduce($datos, function ($acumulador, $dato) {
//         echo "Acumulador: $acumulador, Dato: $dato<br>";
//         if ($dato > $acumulador) {
//             $acumulador = $dato;
//         }
//         return $acumulador;
//     }, $datos[0]);

//     return $salida;
// }

// function mayor(array $datos): int {
//     $salida = $datos[0];
//     foreach ($datos as $dato) {
//         if ($dato > $salida) {
//             $salida = $dato;
//         }
//     }
//     return $salida;
// }

function mayor(array $datos): int
{
    return max(...$datos);
}

echo mayor($numeros) . "<br>";


class Numeros
{
    public array $numeros;

    public function __construct(?array $numeros = [])
    {
        $this->numeros = $numeros;
    }

    public function mayor(): int
    {
        return max(...$this->numeros);
    }
}

$datosNumericos = new Numeros([
    10,
    5,
    30,
    15,
    -200,
    -50
]);

echo $datosNumericos->mayor();
