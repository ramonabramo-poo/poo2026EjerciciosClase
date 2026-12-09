<?php
session_start();

require_once 'app/app.php';
require_once 'helpers/html.php';
require_once 'controladores/index.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11: Aplicación, Helpers y Componente</title>
    <link rel="stylesheet" href="11.css">
</head>

<body>
    <main class="container">
        <?= $contenido ?>
    </main>
</body>

</html>
