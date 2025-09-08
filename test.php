<?php
/**
 * Archivo de prueba para verificar el funcionamiento de la aplicación
 */

require_once 'vendor/autoload.php';
require_once 'app/core/Autoloader.php';
App\Core\Autoloader::register();

use App\Models\Empleado;
use App\Models\Venta;
use App\Models\CalculosFinancieros;

echo "<h1>Pruebas de Funcionalidad</h1>";

// Prueba 1: Empleados
echo "<h2>1. Prueba de Empleados</h2>";
$empleados = [
    new Empleado("Juan Pérez", 3000000, "Ventas"),
    new Empleado("María García", 4500000, "Sistemas"),
    new Empleado("Carlos López", 2800000, "Ventas"),
    new Empleado("Ana Rodríguez", 5200000, "Sistemas"),
    new Empleado("Luis Martín", 3200000, "Marketing")
];

$promedios = Empleado::calcularPromediosPorDepartamento($empleados);
echo "<strong>Promedios por departamento:</strong><br>";
foreach ($promedios as $depto => $data) {
    echo "$depto: $" . number_format($data['promedio'], 2) . "<br>";
}

$deptoMasAlto = Empleado::departamentoConSalarioMasAlto($promedios);
echo "<strong>Departamento con mayor salario:</strong> {$deptoMasAlto['departamento']} ($" . number_format($deptoMasAlto['promedio'], 2) . ")<br>";

// Prueba 2: Ventas
echo "<h2>2. Prueba de Ventas</h2>";
$ventas = [
    new Venta(1, "Cliente A", "Producto X", 5, 100, "2025-01-01"),
    new Venta(2, "Cliente B", "Producto Y", 3, 200, "2025-01-02"),
    new Venta(3, "Cliente A", "Producto X", 2, 100, "2025-01-03"),
    new Venta(4, "Cliente C", "Producto Z", 10, 50, "2025-01-04"),
    new Venta(5, "Cliente B", "Producto Y", 1, 200, "2025-01-05")
];

echo "<strong>Total de ventas:</strong> " . Venta::totalVentas($ventas) . "<br>";
echo "<strong>Cliente que más gastó:</strong> " . Venta::clienteQueMasGasto($ventas) . "<br>";
echo "<strong>Producto más vendido:</strong> " . Venta::productoMasVendido($ventas) . "<br>";



echo "<a href='index.php'>← Volver a la aplicación principal</a>";
?>
