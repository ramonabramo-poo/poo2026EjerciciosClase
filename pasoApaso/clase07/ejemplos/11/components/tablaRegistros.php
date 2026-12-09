<?php

// Widget reutilizable para mostrar registros usando las vistas
function widgetMostrarRegistros(
    array $registros,
    string $titulo = 'Resultados',
    array $columnas = [],
    string $mensajeVacio = 'No hay datos guardados todavía.'
): string {
    $salida = '';
    $tituloLimpio = encode($titulo);

    if (empty($registros)) {
        $salida = render('views/sinDatos.php', [
            'titulo' => $tituloLimpio,
            'mensaje' => encode($mensajeVacio),
        ]);
    } else {

        // Si no se indican encabezados, se usan las claves del primer registro
        if (empty($columnas)) {
            $columnas = array_keys($registros[0]);
        }


        $salida = render('views/listar.php', [
            'titulo' => $tituloLimpio,
            'columnas' => $columnas,
            'registros' => encodeRegistros($registros),
        ]);
    }

    return $salida;
}
