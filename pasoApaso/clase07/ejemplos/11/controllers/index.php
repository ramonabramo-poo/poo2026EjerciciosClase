<?php

require_once 'componentes/tablaRegistros.php';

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
    $registros = $_SESSION['registros'];

    $html = render('vistas/formulario.php', [
        'titulo' => encode('Añadir Usuario'),
    ]);

    $html .= widgetMostrarRegistros(
        $registros,
        'Resultados',
        ['Nombre', 'Edad', 'Correo']
    );

    return $html;
}

// Inicializar la variable de sesión si no existe
if (!isset($_SESSION['registros'])) {
    $_SESSION['registros'] = [];
}

// Enrutador del controlador: ejecutar la acción correspondiente
if (isset($_GET['boton'])) {
    accionGuardar();
} elseif (isset($_GET['limpiar'])) {
    accionLimpiar();
} else {
    $contenido = accionListar();
}
