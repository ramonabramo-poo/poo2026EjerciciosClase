<?php

$datos = [
    [
        'nombre' => 'Lucia',
        'curso' => 'PHP',
        'nota' => 8
    ],
    [
        'nombre' => 'Juan',
        'curso' => 'PHP',
        'nota' => 7
    ]
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Curso</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php
                // echo "<td>" . $datos[0]["nombre"] . "</td>";
                echo "<td>{$datos[0]["nombre"]}</td>";
                ?>
                <td> <?= $datos[0]["curso"] ?></td>
                <td> <?= $datos[0]["nota"] ?></td>
            </tr>
            <tr>
                <td><?= $datos[1]["nombre"] ?></td>
                <td><?= $datos[1]["curso"] ?></td>
                <td><?= $datos[1]["nota"] ?></td>
            </tr>
        </tbody>
    </table>
</body>

</html>