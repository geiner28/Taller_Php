<?php

namespace App\Models;

class Venta
{
    public $id;
    public $cliente;
    public $producto;
    public $cantidad;
    public $precioUnitario;
    public $fecha;

    public function __construct($id, $cliente, $producto, $cantidad, $precioUnitario, $fecha)
    {
        $this->id = $id;
        $this->cliente = $cliente;
        $this->producto = $producto;
        $this->cantidad = $cantidad;
        $this->precioUnitario = $precioUnitario;
        $this->fecha = $fecha;
    }

    public function getTotal()
    {
        return $this->cantidad * $this->precioUnitario;
    }

    public static function totalVentas($ventas)
    {
        return count($ventas);
    }

    public static function clienteQueMasGasto($ventas)
    {
        $gastosClientes = [];

        foreach ($ventas as $venta) {
            $cliente = $venta->cliente;
            $total = $venta->getTotal();

            if (!isset($gastosClientes[$cliente])) {
                $gastosClientes[$cliente] = 0;
            }

            $gastosClientes[$cliente] += $total;
        }

        arsort($gastosClientes);
        return key($gastosClientes);
    }

    public static function productoMasVendido($ventas)
    {
        $ventasProductos = [];

        foreach ($ventas as $venta) {
            $producto = $venta->producto;

            if (!isset($ventasProductos[$producto])) {
                $ventasProductos[$producto] = 0;
            }

            $ventasProductos[$producto] += $venta->cantidad;
        }

        arsort($ventasProductos);
        return key($ventasProductos);
    }
}