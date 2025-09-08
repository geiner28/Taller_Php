<div class="card">
    <div class="card-header">
        <h2>Resultados</h2>
    </div>
    <div class="card-body">
        <?php if (isset($resultados['empleados'])): ?>
        <div class="mb-4">
            <h3>Empleados</h3>
            <h4>Promedios por Departamento:</h4>
            <table class="table table-striped">
                <thead>
                    <tr><th>Departamento</th><th>Promedio Salarial</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados['empleados']['promedios'] as $depto => $data): ?>
                    <tr><td><?= htmlspecialchars($depto) ?></td><td>$<?= number_format($data['promedio'], 2) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h4>Departamento con Salario Más Alto:</h4>
            <p><strong><?= htmlspecialchars($resultados['empleados']['depto_mas_alto']['departamento']) ?></strong>: 
               $<?= number_format($resultados['empleados']['depto_mas_alto']['promedio'], 2) ?></p>

            <h4>Empleados sobre el promedio:</h4>
            <table class="table table-striped">
                <thead>
                    <tr><th>Nombre</th><th>Salario</th><th>Promedio Depto</th><th>Diferencia</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados['empleados']['sobre_promedio'] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['empleado']->nombre) ?></td>
                        <td>$<?= number_format($item['salario'], 2) ?></td>
                        <td>$<?= number_format($item['promedio_depto'], 2) ?></td>
                        <td>$<?= number_format($item['salario'] - $item['promedio_depto'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if (isset($resultados['ventas'])): ?>
        <div class="mb-4">
            <h3>Ventas</h3>
            <p><strong>Total de ventas:</strong> <?= $resultados['ventas']['total_ventas'] ?></p>
            <p><strong>Cliente que más gastó:</strong> <?= htmlspecialchars($resultados['ventas']['cliente_mas_gasto']) ?></p>
            <p><strong>Producto más vendido:</strong> <?= htmlspecialchars($resultados['ventas']['producto_mas_vendido']) ?></p>
        </div>
        <?php endif; ?>

        <?php if (isset($resultados['financiero'])): ?>
        <div class="mb-4">
            <h3>Cálculo Financiero</h3>
            <?php if ($resultados['financiero']['tipo'] === 'interes'): ?>
            <p>Interés compuesto: $<?= number_format($resultados['financiero']['resultado'], 2) ?></p>
            <?php elseif ($resultados['financiero']['tipo'] === 'temperatura'): ?>
            <p>Conversión: <?= $resultados['financiero']['datos']['temperatura'] ?>°C = 
                          <?= number_format($resultados['financiero']['resultado'], 2) ?>
                          <?= strtoupper($resultados['financiero']['datos']['unidad_destino'][0]) ?></p>
            <?php elseif ($resultados['financiero']['tipo'] === 'salario'): ?>
            <p>Salario neto: $<?= number_format($resultados['financiero']['resultado'], 2) ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <form method="post" action="results.php">
            <input type="hidden" name="empleados" value="<?= htmlspecialchars(json_encode($_POST['empleados'] ?? [])) ?>">
            <input type="hidden" name="ventas" value="<?= htmlspecialchars(json_encode($_POST['ventas'] ?? [])) ?>">
            <input type="hidden" name="tipo_calculo" value="<?= $_POST['tipo_calculo'] ?? '' ?>">
            <input type="hidden" name="capital" value="<?= $_POST['capital'] ?? '' ?>">
            <input type="hidden" name="tasa" value="<?= $_POST['tasa'] ?? '' ?>">
            <input type="hidden" name="periodos" value="<?= $_POST['periodos'] ?? '' ?>">
            <input type="hidden" name="temperatura" value="<?= $_POST['temperatura'] ?? '' ?>">
            <input type="hidden" name="unidad_destino" value="<?= $_POST['unidad_destino'] ?? '' ?>">
            <input type="hidden" name="salario_bruto" value="<?= $_POST['salario_bruto'] ?? '' ?>">
            
            <button type="submit" name="generar_pdf" value="1" class="btn btn-success">Descargar PDF</button>
            <a href="form.php" class="btn btn-primary">Volver</a>
        </form>
    </div>
</div>