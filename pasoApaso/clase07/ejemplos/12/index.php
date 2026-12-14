<?php
function obtenerControladorAccion()
{
    // leer URL
    $url = $_SERVER['REQUEST_URI'];
    // dividir URL
    $url = explode('/', $url);
    // obtener controlador
    $controlador = $url[1];
    // obtener accion
    $accion = $url[2];
    // retornar controlador y accion
    return [
        'controlador' => $controlador,
        'accion' => $accion
    ];
}
session_start();
$layout = 'layout.html';
$controlador = 'principal';
$accion = 'index';
$controladorAccion = obtenerControladorAccion();
$controlador = $controladorAccion['controlador'];
$accion = $controladorAccion['accion'];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">

</head>

<body>
    <h1>Datos</h1>

    <!-- ¡Magia! Usamos nuestra propia etiqueta HTML personalizada -->
    <modal-datos></modal-datos>

</body>
<script src="app.js"></script>

</html>