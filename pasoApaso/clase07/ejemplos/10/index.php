<?php
// Arrancar sesión (como en el ejemplo 09)
session_start();

function dd(mixed $dato): void
{
    var_dump($dato);
}


function encode(mixed $dato): string
{
    return htmlspecialchars($dato);
}

// comprobar si tengo que inicializar la sesión
if (!isset($_SESSION['registros'])) {
    $_SESSION['registros'] = [];
}

// comprobar si se ha enviado el formulario
if (isset($_GET['guardar'])) {
    // accion de agregar
    $nombre = trim($_GET['nombre'] ?? '');
    $edad = trim($_GET['edad'] ?? '');
    $correo = trim($_GET['correo'] ?? '');
    

    $_SESSION['registros'][] = [
        'nombre' => $nombre,
        'edad' => $edad,
        'correo' => $correo
    ];
} elseif (isset($_GET['limpiar'])) {
    // accion de limpiar
    $_SESSION['registros'] = [];

    // session_destroy();
    $listado = 'views\sinDatos.php';
}

$registros = $_SESSION['registros'];

$contenido = 'views\formulario.php';

if (empty($registros)) {
    // si no hay datos metidos en la variable de sesion, mostrar mensaje de que no hay datos
    $listado = 'views\sinDatos.php';
} else {
    // si hay datos metidos en la variable de sesion, mostrar la tabla con los datos
    $listado = 'views\listar.php';
}


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio: Formulario y Tabla con Sesiones</title>
    <link rel="stylesheet" href="main.css">
</head>

<body>
    <main class="container">
        <?php
        include $contenido;
        include $listado;
        ?>
    </main>
</body>

</html>