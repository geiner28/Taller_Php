<?php
// Iniciar sesión
session_start();

// Incluir autoloader
require_once 'vendor/autoload.php';
require_once 'app/core/Autoloader.php';
App\Core\Autoloader::register();

use App\Controllers\CalculosController;

// Manejo de generación de PDF
if (isset($_GET['generar_pdf']) && isset($_GET['hash'])) {
    session_start();
    if (isset($_SESSION['resultados']) && md5(serialize($_SESSION['resultados'])) === $_GET['hash']) {
        $controller = new CalculosController();
        $pdf = $controller->generarPDF($_SESSION['resultados']);
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="resultados.pdf"');
        echo $pdf;
        exit;
    }
}

// Manejo de generación de imagen
if (isset($_GET['generar_imagen']) && isset($_GET['hash'])) {
    session_start();
    if (isset($_SESSION['resultados']) && md5(serialize($_SESSION['resultados'])) === $_GET['hash']) {
        $controller = new CalculosController();
        $imagen = $controller->generarImagenResultados($_SESSION['resultados']);
        
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="resultados.png"');
        echo $imagen;
        exit;
    }
}

// Manejo de envío de email
if (isset($_POST['enviar_email']) && isset($_POST['email']) && isset($_POST['resultados'])) {
    try {
        $resultados = unserialize($_POST['resultados']);
        $controller = new CalculosController();
        $controller->enviarEmail($resultados, $_POST['email']);
        echo "<script>alert('Email enviado correctamente!');</script>";
    } catch (Exception $e) {
        echo "<script>alert('Error al enviar email: " . $e->getMessage() . "');</script>";
    }
}

// Procesar formulario si se envió
$resultados = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['enviar_email'])) {
    $controller = new CalculosController();
    $resultados = $controller->procesarDatos($_POST);
    // Guardar resultados en sesión para PDF
    $_SESSION['resultados'] = $resultados;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding: 20px; }
        .card { margin-bottom: 20px; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        .empleado-form, .venta-form { padding: 15px; border: 1px solid #dee2e6; border-radius: 5px; margin-bottom: 10px; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Sistema de Cálculos PHP</h1>
        
        <?php if (!$resultados): ?>
        <!-- Información de la aplicación -->

        <?php endif; ?>

        <?php if ($resultados): ?>
            <!-- MOSTRAR RESULTADOS -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3>Resultados</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($resultados['empleados'])): ?>
                    <div class="mb-4">
                        <h4>📊 Resultados de Empleados</h4>
                        
                        <h5>Promedios por Departamento:</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr><th>Departamento</th><th>Promedio Salarial</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($resultados['empleados']['promedios'] as $depto => $data): ?>
                                <tr>
                                    <td><?= htmlspecialchars($depto) ?></td>
                                    <td>$<?= number_format($data['promedio'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <h5>Departamento con Salario Más Alto:</h5>
                        <div class="alert alert-info">
                            <strong><?= htmlspecialchars($resultados['empleados']['depto_mas_alto']['departamento']) ?></strong>: 
                            $<?= number_format($resultados['empleados']['depto_mas_alto']['promedio'], 2) ?>
                        </div>

                        <h5>Empleados que ganan sobre el promedio:</h5>
                        <?php if (!empty($resultados['empleados']['sobre_promedio'])): ?>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr><th>Nombre</th><th>Salario</th><th>Promedio Depto</th><th>Diferencia</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($resultados['empleados']['sobre_promedio'] as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['empleado']->nombre) ?></td>
                                    <td>$<?= number_format($item['salario'], 2) ?></td>
                                    <td>$<?= number_format($item['promedio_depto'], 2) ?></td>
                                    <td class="text-success">+$<?= number_format($item['salario'] - $item['promedio_depto'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <p class="text-muted">No hay empleados que ganen por encima del promedio de su departamento.</p>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <?php endif; ?>

                    <?php if (isset($resultados['ventas'])): ?>
                    <div class="mb-4">
                        <h4>🛒 Resultados de Ventas</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Total de Ventas</h6>
                                        <h3 class="text-primary"><?= $resultados['ventas']['total_ventas'] ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Cliente que más gastó</h6>
                                        <h4 class="text-success"><?= htmlspecialchars($resultados['ventas']['cliente_mas_gasto']) ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Producto más vendido</h6>
                                        <h4 class="text-info"><?= htmlspecialchars($resultados['ventas']['producto_mas_vendido']) ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <?php endif; ?>

                    <?php if (isset($resultados['financiero'])): ?>
                    <div class="mb-4">
                        <h4>💰 Resultado Financiero</h4>
                        <div class="alert alert-warning">
                            <?php if ($resultados['financiero']['tipo'] === 'interes'): ?>
                                <strong>Interés Compuesto:</strong> $<?= number_format($resultados['financiero']['resultado'], 2) ?>
                                <br><small>Capital inicial: $<?= number_format($resultados['financiero']['datos']['capital'], 2) ?> | 
                                Tasa: <?= $resultados['financiero']['datos']['tasa'] ?>% | 
                                Años: <?= $resultados['financiero']['datos']['periodos'] ?></small>
                            <?php elseif ($resultados['financiero']['tipo'] === 'temperatura'): ?>
                                <strong>Conversión de Temperatura:</strong> 
                                <?= $resultados['financiero']['datos']['temperatura'] ?>°C = 
                                <?= number_format($resultados['financiero']['resultado'], 2) ?>°
                                <?= ucfirst($resultados['financiero']['datos']['unidad_destino']) ?>
                            <?php elseif ($resultados['financiero']['tipo'] === 'salario'): ?>
                                <strong>Salario Neto:</strong> $<?= number_format($resultados['financiero']['resultado'], 2) ?>
                                <br><small>Salario bruto: $<?= number_format($resultados['financiero']['datos']['salario_bruto'], 2) ?> | 
                                Deducciones: $<?= number_format($resultados['financiero']['datos']['salario_bruto'] - $resultados['financiero']['resultado'], 2) ?></small>
                            <?php elseif ($resultados['financiero']['tipo'] === 'velocidad'): ?>
                                <strong>Conversión de Velocidad:</strong> 
                                <?= $resultados['financiero']['datos']['velocidad_valor'] ?> <?= strtoupper($resultados['financiero']['datos']['velocidad_origen']) ?> = 
                                <?= number_format($resultados['financiero']['resultado'], 2) ?> <?= strtoupper($resultados['financiero']['datos']['velocidad_destino']) ?>
                            <?php elseif ($resultados['financiero']['tipo'] === 'tiempo'): ?>
                                <strong>Conversión de Tiempo:</strong> 
                                <?= $resultados['financiero']['datos']['tiempo_valor'] ?> <?= $resultados['financiero']['datos']['tiempo_origen'] ?> = 
                                <?= number_format($resultados['financiero']['resultado'], 2) ?> <?= $resultados['financiero']['datos']['tiempo_destino'] ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!isset($resultados['empleados']) && !isset($resultados['ventas']) && !isset($resultados['financiero'])): ?>
                    <div class="alert alert-info">
                        <h5>ℹ️ Sin resultados</h5>
                        <p>No se procesaron datos. Asegúrate de llenar al menos una sección (Empleados, Ventas o Cálculos Financieros) antes de enviar el formulario.</p>
                    </div>
                    <?php endif; ?>

                    <a href="index.php" class="btn btn-primary">Volver al Formulario</a>
                    <a href="?generar_pdf=1&hash=<?= md5(serialize($resultados)) ?>" class="btn btn-danger" target="_blank">Generar PDF</a>
                    <a href="?generar_imagen=1&hash=<?= md5(serialize($resultados)) ?>" class="btn btn-info" target="_blank">Generar Imagen</a>
                    <button type="button" class="btn btn-success" onclick="mostrarFormularioEmail()">Enviar por Email</button>
                    
                    <!-- Formulario para envío de email -->
                    <div id="form-email" style="display:none;" class="mt-3">
                        <form method="post" action="index.php">
                            <input type="hidden" name="resultados" value="<?= htmlspecialchars(serialize($resultados)) ?>">
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Ingresa tu email" required>
                                <button type="submit" name="enviar_email" class="btn btn-outline-success">Enviar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <br>
        <?php endif; ?>

        <!-- FORMULARIO -->
        <form method="post" action="index.php" onsubmit="return validarFormulario()">
            <div class="row">
                <!-- EMPLEADOS -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4>👥 Datos de Empleados</h4>
                            <small class="text-white-50">Opcional - Solo si quieres analizar empleados</small>
                        </div>
                        <div class="card-body">
                            <div id="empleados-container">
                                <div class="empleado-form">
                                    <input type="text" name="empleados[0][nombre]" placeholder="Nombre" class="form-control mb-2">
                                    <input type="number" name="empleados[0][salario]" placeholder="Salario" class="form-control mb-2" step="0.01">
                                    <input type="text" name="empleados[0][departamento]" placeholder="Departamento" class="form-control">
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary mt-2" onclick="agregarEmpleado()">+ Agregar Empleado</button>
                        </div>
                    </div>
                </div>

                <!-- VENTAS -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h4>🛒 Datos de Ventas</h4>
                            <small class="text-white-50">Opcional - Solo si quieres analizar ventas</small>
                        </div>
                        <div class="card-body">
                            <div id="ventas-container">
                                <div class="venta-form">
                                    <input type="text" name="ventas[0][cliente]" placeholder="Cliente" class="form-control mb-2">
                                    <input type="text" name="ventas[0][producto]" placeholder="Producto" class="form-control mb-2">
                                    <input type="number" name="ventas[0][cantidad]" placeholder="Cantidad" class="form-control mb-2" min="1">
                                    <input type="number" name="ventas[0][precio_unitario]" placeholder="Precio Unitario" class="form-control mb-2" step="0.01">
                                    <input type="date" name="ventas[0][fecha]" class="form-control">
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary mt-2" onclick="agregarVenta()">+ Agregar Venta</button>
                        </div>
                    </div>
                </div>
            </div>

            <br>

            <!-- CÁLCULOS FINANCIEROS -->
            <div class="card">
                <div class="card-header bg-warning">
                    <h4> Cálculos </h4>
                </div>
                <div class="card-body">
                    <select name="tipo_calculo" class="form-select mb-3" onchange="mostrarCamposCalculo(this.value)">
                        <option value="">Seleccionar cálculo</option>
                        <option value="interes">Interés Compuesto</option>
                        <option value="temperatura">Conversión de Temperatura</option>
                        <option value="salario">Salario Neto (Colombia)</option>
                        <option value="velocidad">Conversión de Velocidad</option>
                        <option value="tiempo">Conversión de Tiempo</option>
                    </select>

                    <div id="campos-interes" style="display:none;">
                        <input type="number" name="capital" placeholder="Capital inicial" class="form-control mb-2" step="0.01">
                        <input type="number" name="tasa" placeholder="Tasa de interés anual (%)" class="form-control mb-2" step="0.01">
                        <input type="number" name="periodos" placeholder="Número de años" class="form-control" min="1">
                    </div>

                    <div id="campos-temperatura" style="display:none;">
                        <input type="number" name="temperatura" placeholder="Temperatura en Celsius" class="form-control mb-2" step="0.1">
                        <select name="unidad_destino" class="form-select">
                            <option value="fahrenheit">Fahrenheit</option>
                            <option value="kelvin">Kelvin</option>
                            <option value="rankine">Rankine</option>
                        </select>
                    </div>

                    <div id="campos-salario" style="display:none;">
                        <input type="number" name="salario_bruto" placeholder="Salario bruto mensual" class="form-control" step="0.01">
                        <small class="text-muted">Se aplicarán las deducciones de ley en Colombia</small>
                    </div>

                    <div id="campos-velocidad" style="display:none;">
                        <input type="number" name="velocidad_valor" placeholder="Valor de velocidad" class="form-control mb-2" step="0.01">
                        <div class="row">
                            <div class="col-md-6">
                                <select name="velocidad_origen" class="form-select mb-2">
                                    <option value="kmh">Km/h</option>
                                    <option value="mph">Millas/h</option>
                                    <option value="ms">m/s</option>
                                    <option value="nudos">Nudos</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select name="velocidad_destino" class="form-select mb-2">
                                    <option value="kmh">Km/h</option>
                                    <option value="mph">Millas/h</option>
                                    <option value="ms">m/s</option>
                                    <option value="nudos">Nudos</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="campos-tiempo" style="display:none;">
                        <input type="number" name="tiempo_valor" placeholder="Valor de tiempo" class="form-control mb-2" step="0.01">
                        <div class="row">
                            <div class="col-md-6">
                                <select name="tiempo_origen" class="form-select mb-2">
                                    <option value="segundos">Segundos</option>
                                    <option value="minutos">Minutos</option>
                                    <option value="horas">Horas</option>
                                    <option value="dias">Días</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <select name="tiempo_destino" class="form-select mb-2">
                                    <option value="segundos">Segundos</option>
                                    <option value="minutos">Minutos</option>
                                    <option value="horas">Horas</option>
                                    <option value="dias">Días</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <br>

            <!-- BOTÓN ENVIAR -->
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-lg">Calcular Resultados</button>
            </div>
        </form>
        
        <!-- Enlaces adicionales -->
        <div class="text-center mt-4">
            <a href="test.php" class="btn btn-outline-secondary">ejercicios 1-2</a>
        </div>
    </div>

    <script>
    let empleadoCount = 1;
    let ventaCount = 1;

    function agregarEmpleado() {
        const container = document.getElementById('empleados-container');
        const newForm = document.createElement('div');
        newForm.className = 'empleado-form';
        newForm.innerHTML = `
            <input type="text" name="empleados[${empleadoCount}][nombre]" placeholder="Nombre" class="form-control mb-2">
            <input type="number" name="empleados[${empleadoCount}][salario]" placeholder="Salario" class="form-control mb-2" step="0.01">
            <input type="text" name="empleados[${empleadoCount}][departamento]" placeholder="Departamento" class="form-control">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">Eliminar</button>
        `;
        container.appendChild(newForm);
        empleadoCount++;
    }

    function agregarVenta() {
        const container = document.getElementById('ventas-container');
        const newForm = document.createElement('div');
        newForm.className = 'venta-form';
        newForm.innerHTML = `
            <input type="text" name="ventas[${ventaCount}][cliente]" placeholder="Cliente" class="form-control mb-2">
            <input type="text" name="ventas[${ventaCount}][producto]" placeholder="Producto" class="form-control mb-2">
            <input type="number" name="ventas[${ventaCount}][cantidad]" placeholder="Cantidad" class="form-control mb-2" min="1">
            <input type="number" name="ventas[${ventaCount}][precio_unitario]" placeholder="Precio Unitario" class="form-control mb-2" step="0.01">
            <input type="date" name="ventas[${ventaCount}][fecha]" class="form-control">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">Eliminar</button>
        `;
        container.appendChild(newForm);
        ventaCount++;
    }

    function mostrarCamposCalculo(tipo) {
        document.getElementById('campos-interes').style.display = 'none';
        document.getElementById('campos-temperatura').style.display = 'none';
        document.getElementById('campos-salario').style.display = 'none';
        document.getElementById('campos-velocidad').style.display = 'none';
        document.getElementById('campos-tiempo').style.display = 'none';
        
        if (tipo) {
            document.getElementById('campos-' + tipo).style.display = 'block';
        }
    }
    
    function mostrarFormularioEmail() {
        const formEmail = document.getElementById('form-email');
        formEmail.style.display = formEmail.style.display === 'none' ? 'block' : 'none';
    }
    
    function validarFormulario() {
        // Verificar si hay al menos datos de empleados, ventas o cálculo financiero
        const tipoCalculo = document.querySelector('select[name="tipo_calculo"]').value;
        const empleados = document.querySelectorAll('input[name*="empleados"][name*="nombre"]');
        const ventas = document.querySelectorAll('input[name*="ventas"][name*="cliente"]');
        
        let hayEmpleados = false;
        let hayVentas = false;
        
        // Verificar si hay empleados con datos
        for (let emp of empleados) {
            if (emp.value.trim() !== '') {
                hayEmpleados = true;
                break;
            }
        }
        
        // Verificar si hay ventas con datos
        for (let venta of ventas) {
            if (venta.value.trim() !== '') {
                hayVentas = true;
                break;
            }
        }
        
        // Si no hay empleados, ventas ni cálculo financiero, mostrar error
        if (!hayEmpleados && !hayVentas && !tipoCalculo) {
            alert('Por favor, llena al menos una sección: Empleados, Ventas o selecciona un Cálculo Financiero.');
            return false;
        }
        
        // Si hay cálculo financiero seleccionado, validar sus campos requeridos
        if (tipoCalculo) {
            const camposDiv = document.getElementById('campos-' + tipoCalculo);
            const inputs = camposDiv.querySelectorAll('input, select');
            
            for (let input of inputs) {
                if (input.value.trim() === '') {
                    alert('Por favor, completa todos los campos del cálculo financiero seleccionado.');
                    input.focus();
                    return false;
                }
            }
        }
        
        return true; // Todo está bien, enviar el formulario
    }
    </script>
</body>
</html>