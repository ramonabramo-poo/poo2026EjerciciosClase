<?php

require_once 'components/tablaRegistros.php';

function accionGuardar(): void
{
    $nombre = trim($_GET['nombre'] ?? '');
    $edad = trim($_GET['edad'] ?? '');
    $correo = trim($_GET['correo'] ?? '');

    $_SESSION['registros'][] = [
        'nombre' => $nombre,
        'edad' => $edad,
        'correo' => $correo,
    ];


    redirigir('index.php');
}

function accionLimpiar(): void
{
    $_SESSION = [];
    session_destroy();

    redirigir('index.php');
}

function accionListar(): string
{
    // obtener los registros de la sesión
    $registros = $_SESSION['registros'];

    // muestro el formulario
    $html = render('views/formulario.php', [
        'titulo' => encode('Añadir Usuario')
    ]);

    // muestro los datos
    $html .= widgetMostrarRegistros(
        $registros,
        'Resultados',
        ['nombre', 'edad', 'correo']
    );

    return $html;
}

// Inicializar la variable de sesión si no existe
if (!isset($_SESSION['registros'])) {
    $_SESSION['registros'] = [];
}

// Enrutador del controlador: ejecutar la acción correspondiente
if (isset($_GET['boton'])) {
    // si he apretado el boton de guardar en el formulario llamo a la accion guardar
    accionGuardar();
} elseif (isset($_GET['limpiar'])) {
    // si he apretado el boton de limpiar llamo a la accion limpiar
    accionLimpiar();
} else {
    // si no he apretado ningun boton llamo a la accion listar
    $contenido = accionListar();
}
