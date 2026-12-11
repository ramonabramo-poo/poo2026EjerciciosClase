<?php
// introducir dos numeros e indicar cual de ellos es mayor

$numero1 = 0;
$numero2 = 0;
$salida = '';

$numero1 = 100;
$numero2 = 20;


if ($numero1 > $numero2) {
    $salida = "El numero 1 vale {$numero1} y es mayor que el numero 2 que vale {$numero2}";
} else {
    $salida = "El numero 2 vale {$numero2} y es mayor que el numero 1 que vale {$numero1}";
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
    <?= $salida ?>
</body>

</html>