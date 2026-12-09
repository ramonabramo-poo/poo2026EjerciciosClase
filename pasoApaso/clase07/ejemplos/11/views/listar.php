<section class="table-section">
    <div class="table-header">
        <h2><?= $titulo ?> (<?= count($registros) ?>)</h2>
        <form method="get">
            <button type="submit" name="limpiar" class="btn-danger">Vaciar lista</button>
        </form>
    </div>
    <table id="resultsTable">
        <thead>
            <tr>
                <?php foreach ($columnas as $columna): ?>
                    <th><?= $columna ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody id="tableBody">
            <?php foreach ($registros as $registro): ?>
                <tr>
                    <?php foreach ($registro as $valor): ?>
                        <td><?= $valor ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
