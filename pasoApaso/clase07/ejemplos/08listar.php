<table>
    <tr>
        <th>Nombre</th>
        <th>Apellido</th>
    </tr>
    <tr>
        <?php
        foreach ($registro as $valor) {
            echo "<td>$valor</td>";
        }
        ?>
    </tr>
</table>