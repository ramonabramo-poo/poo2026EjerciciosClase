<?php

// Escapa texto para mostrarlo de forma segura en HTML (evita XSS)
function encode(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Escapa todos los campos de un array de registros
function encodeRegistros(array $registros): array
{
    $registrosLimpios = [];

    foreach ($registros as $registro) {
        $filaLimpia = [];
        foreach ($registro as $campo => $valor) {
            $filaLimpia[$campo] = encode($valor);
        }
        $registrosLimpios[] = $filaLimpia;
    }

    return $registrosLimpios;
}
