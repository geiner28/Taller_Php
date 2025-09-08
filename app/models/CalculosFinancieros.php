<?php

namespace App\Models;

class CalculosFinancieros
{
    /**
     * Calcular interés compuesto
     * Fórmula: A = P(1 + r/n)^(nt)
     * Donde: P = capital inicial, r = tasa de interés anual, n = número de veces que se capitaliza por año, t = tiempo en años
     */
    public static function calcularInteresCompuesto($capital, $tasa, $periodos, $frecuencia = 1)
    {
        $tasaDecimal = $tasa / 100;
        return $capital * pow((1 + ($tasaDecimal / $frecuencia)), ($frecuencia * $periodos));
    }

    /**
     * Conversión de temperatura
     */
    public static function convertirTemperatura($celsius, $unidadDestino)
    {
        switch (strtolower($unidadDestino)) {
            case 'fahrenheit':
                return ($celsius * 9/5) + 32;
            case 'kelvin':
                return $celsius + 273.15;
            case 'rankine':
                return ($celsius + 273.15) * 9/5;
            default:
                return $celsius;
        }
    }

    /**
     * Calcular salario neto aplicando deducciones colombianas
     */
    public static function calcularSalarioNeto($salarioBruto)
    {
        // Deducciones en Colombia 2025
        $salud = $salarioBruto * 0.04; // 4% EPS
        $pension = $salarioBruto * 0.04; // 4% Pensión
        $fondoSolidaridad = 0;
        
        // Fondo de solidaridad pensional (salarios superiores a 4 SMMLV)
        if ($salarioBruto > 5200000) { // Aprox 4 SMMLV en 2025
            $fondoSolidaridad = $salarioBruto * 0.01; // 1%
        }
        
        // Si gana más de 20 SMMLV, aplica fondo adicional
        if ($salarioBruto > 26000000) {
            $fondoSolidaridad += $salarioBruto * 0.01; // 1% adicional
        }

        return $salarioBruto - ($salud + $pension + $fondoSolidaridad);
    }

    /**
     * Conversión de velocidad
     */
    public static function convertirVelocidad($valor, $unidadOrigen, $unidadDestino)
    {
        // Convertir todo a m/s primero
        $valorEnMS = 0;
        
        switch (strtolower($unidadOrigen)) {
            case 'kmh':
            case 'km/h':
                $valorEnMS = $valor / 3.6;
                break;
            case 'mph':
                $valorEnMS = $valor * 0.44704;
                break;
            case 'ms':
            case 'm/s':
                $valorEnMS = $valor;
                break;
            case 'nudos':
            case 'knots':
                $valorEnMS = $valor * 0.514444;
                break;
        }
        
        // Convertir de m/s a la unidad destino
        switch (strtolower($unidadDestino)) {
            case 'kmh':
            case 'km/h':
                return $valorEnMS * 3.6;
            case 'mph':
                return $valorEnMS / 0.44704;
            case 'ms':
            case 'm/s':
                return $valorEnMS;
            case 'nudos':
            case 'knots':
                return $valorEnMS / 0.514444;
            default:
                return $valorEnMS;
        }
    }

    /**
     * Conversión de tiempo
     */
    public static function convertirTiempo($valor, $unidadOrigen, $unidadDestino)
    {
        // Convertir todo a segundos primero
        $valorEnSegundos = 0;
        
        switch (strtolower($unidadOrigen)) {
            case 'segundos':
            case 's':
                $valorEnSegundos = $valor;
                break;
            case 'minutos':
            case 'min':
                $valorEnSegundos = $valor * 60;
                break;
            case 'horas':
            case 'h':
                $valorEnSegundos = $valor * 3600;
                break;
            case 'dias':
            case 'd':
                $valorEnSegundos = $valor * 86400;
                break;
        }
        
        // Convertir de segundos a la unidad destino
        switch (strtolower($unidadDestino)) {
            case 'segundos':
            case 's':
                return $valorEnSegundos;
            case 'minutos':
            case 'min':
                return $valorEnSegundos / 60;
            case 'horas':
            case 'h':
                return $valorEnSegundos / 3600;
            case 'dias':
            case 'd':
                return $valorEnSegundos / 86400;
            default:
                return $valorEnSegundos;
        }
    }

    /**
     * Calcular valor presente neto (VPN)
     */
    public static function calcularVPN($flujosCaja, $tasaDescuento)
    {
        $vpn = 0;
        $tasaDecimal = $tasaDescuento / 100;
        
        foreach ($flujosCaja as $periodo => $flujo) {
            $vpn += $flujo / pow((1 + $tasaDecimal), $periodo);
        }
        
        return $vpn;
    }

    /**
     * Calcular tasa interna de retorno (TIR) - método simplificado
     */
    public static function calcularTIR($flujosCaja, $precision = 0.01)
    {
        $tasa = 0.1; // Empezar con 10%
        $incremento = 0.01;
        $vpnAnterior = self::calcularVPN($flujosCaja, $tasa * 100);
        
        // Buscar la tasa donde VPN sea cercano a 0
        for ($i = 0; $i < 1000; $i++) {
            $tasa += $incremento;
            $vpnActual = self::calcularVPN($flujosCaja, $tasa * 100);
            
            if (abs($vpnActual) < $precision) {
                return $tasa * 100; // Retornar como porcentaje
            }
            
            // Si cambió de signo, ajustar incremento
            if (($vpnAnterior > 0 && $vpnActual < 0) || ($vpnAnterior < 0 && $vpnActual > 0)) {
                $incremento = $incremento / 2;
                $tasa -= $incremento;
            }
            
            $vpnAnterior = $vpnActual;
        }
        
        return $tasa * 100;
    }
}