<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .section { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Resultados de Cálculos</h1>
    
    <?php if (isset($resultados['empleados'])): ?>
    <div class="section">
        <h2>Resultados de Empleados</h2>
        <h3>Promedios por Departamento</h3>
        <table>
            <tr><th>Departamento</th><th>Promedio Salarial</th></tr>
            <?php foreach ($resultados['empleados']['promedios'] as $depto => $data): ?>
            <tr><td><?= $depto ?></td><td>$<?= number_format($data['promedio'], 2) ?></td></tr>
            <?php endforeach; ?>
        </table>
        
        <h3>Departamento con Salario Más Alto</h3>
        <p><?= $resultados['empleados']['depto_mas_alto']['departamento'] ?>: 
           $<?= number_format($resultados['empleados']['depto_mas_alto']['promedio'], 2) ?></p>
    </div>
    <?php endif; ?>

    <?php if (isset($resultados['ventas'])): ?>
    <div class="section">
        <h2>Resultados de Ventas</h2>
        <p>Total Ventas: <?= $resultados['ventas']['total_ventas'] ?></p>
        <p>Cliente que más gastó: <?= $resultados['ventas']['cliente_mas_gasto'] ?></p>
        <p>Producto más vendido: <?= $resultados['ventas']['producto_mas_vendido'] ?></p>
    </div>
    <?php endif; ?>
</body>
</html>