<?php
// introducir dos numeros e indicar cual de ellos es mayor

function comparar($numero1, $numero2)
{
    $salida = '';
    if ($numero1 > $numero2) {
        $salida = "El numero 1 vale {$numero1} y es mayor que el numero 2 que vale {$numero2}";
    } else {
        $salida = "El numero 2 vale {$numero2} y es mayor que el numero 1 que vale {$numero1}";
    }
    return $salida;
}

$numero1 = 0;
$numero2 = 0;
$salida = '';
$vista = '';

// mostrar el resultado porque has pulsado el botón enviar
if (isset($_GET['enviar'])) {
    $vista = 'resultado';
    $numero1 = $_GET['numero1'];
    $numero2 = $_GET['numero2'];
    $salida = comparar($numero1, $numero2);
} else {
    $vista = 'formulario';
    $salida = 'Por favor, introduce dos numeros';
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
    <?php
    if ($vista === 'formulario') {
    ?>
        <form method="get">
            <div>
                <label for="numero1">Numero 1</label>
                <input type="number" name="numero1" id="numero1">
            </div>
            <div>
                <label for="numero2">Numero 2</label>
                <input type="number" name="numero2" id="numero2">
            </div>
            <button type="submit" name="enviar">Enviar</button>
        </form>
    <?php
    }
    ?>

    <?= $salida ?>
</body>

</html>