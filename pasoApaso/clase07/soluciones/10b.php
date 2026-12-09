<?php
function render(string $vista, ?array $parametros): string
{
    ob_start();
    extract($parametros);
    include $vista;
    return ob_get_clean();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?= render('10bVista.php', ['titulo' => 'Ejemplo', 'contenido' => 'Hola clase'])  ?>
</body>

</html>