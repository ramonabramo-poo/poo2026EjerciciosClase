<?php

// declaro e inicializo variable
$registro = []; // almacena los datos del formulario

if (isset($_GET['boton'])) {
    $registro = $_GET;
}
// no recomendable (trutty)
// if ($_GET) {
//     $registro = $_GET;
// }

// con empty
// if (!empty($_GET)) {
//     $registro = $_GET;
// }

// controlador
if (empty($registro)) {
    $vista = "08formulario.php";
} else {
    $vista = "08listar.php";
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
    include $vista;
    ?>

</body>


</html>