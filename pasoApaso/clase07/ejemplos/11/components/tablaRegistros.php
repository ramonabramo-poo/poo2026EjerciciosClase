<?php

// Widget reutilizable para mostrar registros usando las vistas
function widgetMostrarRegistros(
    array $registros,
    string $titulo = 'Resultados',
    array $columnas = [],
    string $mensajeVacio = 'No hay datos guardados todavía.'
): string {
    $tituloLimpio = encode($titulo);

    if (empty($registros)) {
        return render('vistas/sinDatos.php', [
            'titulo' => $tituloLimpio,
            'mensaje' => encode($mensajeVacio),
        ]);
    }

    // Si no se indican encabezados, se usan las claves del primer registro
    if (empty($columnas)) {
        $columnas = array_keys($registros[0]);
    }

    $columnasLimpias = [];
    foreach ($columnas as $columna) {
        $columnasLimpias[] = encode($columna);
    }

    return render('vistas/listar.php', [
        'titulo' => $tituloLimpio,
        'columnas' => $columnasLimpias,
        'registros' => encodeRegistros($registros),
    ]);
}
