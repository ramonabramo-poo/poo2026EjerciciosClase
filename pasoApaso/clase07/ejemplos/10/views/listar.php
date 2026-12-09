<section class="table-section">
    <div class="table-header">
        <h2>Resultados </h2>
        <form method="get">
            <button type="submit" name="limpiar" class="btn-danger">Vaciar lista</button>
        </form>
    </div>
    <table id="resultsTable">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Correo</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            <?php
            foreach ($registros as $registro) {
                echo '<tr>';
                echo "<td>{$registro['nombre']}</td>";
                echo "<td>{$registro['edad']}</td>";
                echo "<td>{$registro['correo']}</td>";
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</section>