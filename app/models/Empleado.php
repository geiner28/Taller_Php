<?php

namespace App\Models;

class Empleado
{
    public $nombre;
    public $salario;
    public $departamento;

    public function __construct($nombre, $salario, $departamento)
    {
        $this->nombre = $nombre;
        $this->salario = $salario;
        $this->departamento = $departamento;
    }

    public static function calcularPromediosPorDepartamento($empleados)
    {
        $departamentos = [];
        
        foreach ($empleados as $empleado) {
            $depto = $empleado->departamento;
            
            if (!isset($departamentos[$depto])) {
                $departamentos[$depto] = [
                    'total' => 0,
                    'count' => 0,
                    'promedio' => 0
                ];
            }
            
            $departamentos[$depto]['total'] += $empleado->salario;
            $departamentos[$depto]['count']++;
        }

        foreach ($departamentos as $depto => $data) {
            $departamentos[$depto]['promedio'] = $data['total'] / $data['count'];
        }

        return $departamentos;
    }

    public static function departamentoConSalarioMasAlto($departamentos)
    {
        $maxPromedio = 0;
        $deptoMax = '';

        foreach ($departamentos as $depto => $data) {
            if ($data['promedio'] > $maxPromedio) {
                $maxPromedio = $data['promedio'];
                $deptoMax = $depto;
            }
        }

        return ['departamento' => $deptoMax, 'promedio' => $maxPromedio];
    }

    public static function empleadosSobrePromedio($empleados, $departamentos)
    {
        $resultados = [];

        foreach ($empleados as $empleado) {
            $promedioDepto = $departamentos[$empleado->departamento]['promedio'];
            
            if ($empleado->salario > $promedioDepto) {
                $resultados[] = [
                    'empleado' => $empleado,
                    'salario' => $empleado->salario,
                    'promedio_depto' => $promedioDepto
                ];
            }
        }

        return $resultados;
    }
}