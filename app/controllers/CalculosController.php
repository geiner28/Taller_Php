<?php

namespace App\Controllers;

use App\Models\Empleado;
use App\Models\Venta;
use App\Models\CalculosFinancieros;
use Intervention\Image\ImageManagerStatic as Image;
use Dompdf\Dompdf;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

class CalculosController
{
    public function procesarDatos($data)
    {
        $resultados = [];

        // Procesar empleados
        if (isset($data['empleados']) && !empty($data['empleados'])) {
            $empleados = [];
            
            foreach ($data['empleados'] as $emp) {
                if (!empty($emp['nombre']) && !empty($emp['salario']) && !empty($emp['departamento'])) {
                    $empleados[] = new Empleado($emp['nombre'], (float)$emp['salario'], $emp['departamento']);
                }
            }

            if (!empty($empleados)) {
                $promedios = Empleado::calcularPromediosPorDepartamento($empleados);
                $deptoMasAlto = Empleado::departamentoConSalarioMasAlto($promedios);
                $sobrePromedio = Empleado::empleadosSobrePromedio($empleados, $promedios);

                $resultados['empleados'] = [
                    'promedios' => $promedios,
                    'depto_mas_alto' => $deptoMasAlto,
                    'sobre_promedio' => $sobrePromedio
                ];
            }
        }

        // Procesar ventas
        if (isset($data['ventas']) && !empty($data['ventas'])) {
            $ventas = [];
            
            foreach ($data['ventas'] as $index => $venta) {
                if (!empty($venta['cliente']) && !empty($venta['producto']) && 
                    !empty($venta['cantidad']) && !empty($venta['precio_unitario']) && 
                    !empty($venta['fecha'])) {
                    
                    $ventas[] = new Venta(
                        $index + 1, // ID único basado en el índice
                        $venta['cliente'],
                        $venta['producto'],
                        (int)$venta['cantidad'],
                        (float)$venta['precio_unitario'],
                        $venta['fecha']
                    );
                }
            }

            if (!empty($ventas)) {
                $resultados['ventas'] = [
                    'total_ventas' => Venta::totalVentas($ventas),
                    'cliente_mas_gasto' => Venta::clienteQueMasGasto($ventas),
                    'producto_mas_vendido' => Venta::productoMasVendido($ventas)
                ];
            }
        }

        // Procesar cálculos financieros
        if (isset($data['tipo_calculo']) && !empty($data['tipo_calculo'])) {
            $tipo = $data['tipo_calculo'];
            $resultado = 0;
            
            switch ($tipo) {
                case 'interes':
                    if (isset($data['capital']) && isset($data['tasa']) && isset($data['periodos'])) {
                        $resultado = CalculosFinancieros::calcularInteresCompuesto(
                            (float)$data['capital'],
                            (float)$data['tasa'],
                            (int)$data['periodos']
                        );
                    }
                    break;
                
                case 'temperatura':
                    if (isset($data['temperatura']) && isset($data['unidad_destino'])) {
                        $resultado = CalculosFinancieros::convertirTemperatura(
                            (float)$data['temperatura'],
                            $data['unidad_destino']
                        );
                    }
                    break;
                
                case 'salario':
                    if (isset($data['salario_bruto'])) {
                        $resultado = CalculosFinancieros::calcularSalarioNeto((float)$data['salario_bruto']);
                    }
                    break;
                
                case 'velocidad':
                    if (isset($data['velocidad_valor']) && isset($data['velocidad_origen']) && isset($data['velocidad_destino'])) {
                        $resultado = CalculosFinancieros::convertirVelocidad(
                            (float)$data['velocidad_valor'],
                            $data['velocidad_origen'],
                            $data['velocidad_destino']
                        );
                    }
                    break;
                
                case 'tiempo':
                    if (isset($data['tiempo_valor']) && isset($data['tiempo_origen']) && isset($data['tiempo_destino'])) {
                        $resultado = CalculosFinancieros::convertirTiempo(
                            (float)$data['tiempo_valor'],
                            $data['tiempo_origen'],
                            $data['tiempo_destino']
                        );
                    }
                    break;
            }

            $resultados['financiero'] = [
                'tipo' => $tipo,
                'resultado' => $resultado,
                'datos' => $data
            ];
        }

        return $resultados;
    }

    public function generarPDF($resultados)
    {
        $dompdf = new Dompdf();
        $html = $this->generarHTMLResultados($resultados);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        return $dompdf->output();
    }

    public function enviarEmail($resultados, $emailDestino)
    {
        // Nota: Para desarrollo local, el email no se enviará realmente
        // En producción, configurar un servidor SMTP real
        try {
            $transport = Transport::fromDsn('smtp://localhost:1025');
            $mailer = new Mailer($transport);

            $email = (new Email())
                ->from('no-reply@miapp.com')
                ->to($emailDestino)
                ->subject('Resultados de tus cálculos')
                ->html($this->generarHTMLResultados($resultados));

            $mailer->send($email);
            return true;
        } catch (Exception $e) {
            // En desarrollo, simular envío exitoso
            error_log("Email simulado enviado a: " . $emailDestino);
            return true;
        }
    }

    private function generarHTMLResultados($resultados)
    {
        ob_start();
        include __DIR__ . '/../../templates/resultados_pdf.php';
        return ob_get_clean();
    }

    /**
     * Crear una imagen con los resultados usando Intervention Image
     */
    public function generarImagenResultados($resultados)
    {
        try {
            // Crear una imagen de 800x600
            $img = Image::canvas(800, 600, '#ffffff');
            
            // Agregar título
            $img->text('Resultados de Cálculos', 400, 50, function($font) {
                $font->size(24);
                $font->color('#333333');
                $font->align('center');
                $font->valign('top');
            });
            
            $y = 100;
            
            // Agregar resultados de empleados
            if (isset($resultados['empleados'])) {
                $img->text('📊 Empleados:', 50, $y, function($font) {
                    $font->size(16);
                    $font->color('#0066cc');
                });
                $y += 30;
                
                $depto = $resultados['empleados']['depto_mas_alto'];
                $img->text('Depto con mayor salario: ' . $depto['departamento'], 50, $y, function($font) {
                    $font->size(14);
                    $font->color('#333333');
                });
                $y += 25;
                
                $img->text('Promedio: $' . number_format($depto['promedio'], 2), 50, $y, function($font) {
                    $font->size(14);
                    $font->color('#333333');
                });
                $y += 40;
            }
            
            // Agregar resultados de ventas
            if (isset($resultados['ventas'])) {
                $img->text('🛒 Ventas:', 50, $y, function($font) {
                    $font->size(16);
                    $font->color('#0066cc');
                });
                $y += 30;
                
                $img->text('Total ventas: ' . $resultados['ventas']['total_ventas'], 50, $y, function($font) {
                    $font->size(14);
                    $font->color('#333333');
                });
                $y += 25;
                
                $img->text('Mejor cliente: ' . $resultados['ventas']['cliente_mas_gasto'], 50, $y, function($font) {
                    $font->size(14);
                    $font->color('#333333');
                });
                $y += 40;
            }
            
            // Agregar resultados financieros
            if (isset($resultados['financiero'])) {
                $img->text('💰 Financiero:', 50, $y, function($font) {
                    $font->size(16);
                    $font->color('#0066cc');
                });
                $y += 30;
                
                $texto = '';
                switch($resultados['financiero']['tipo']) {
                    case 'interes':
                        $texto = 'Interés compuesto: $' . number_format($resultados['financiero']['resultado'], 2);
                        break;
                    case 'temperatura':
                        $texto = 'Conversión: ' . number_format($resultados['financiero']['resultado'], 2) . '°';
                        break;
                    case 'salario':
                        $texto = 'Salario neto: $' . number_format($resultados['financiero']['resultado'], 2);
                        break;
                    default:
                        $texto = 'Resultado: ' . number_format($resultados['financiero']['resultado'], 2);
                }
                
                $img->text($texto, 50, $y, function($font) {
                    $font->size(14);
                    $font->color('#333333');
                });
            }
            
            // Agregar marca de tiempo
            $img->text('Generado: ' . date('Y-m-d H:i:s'), 50, 550, function($font) {
                $font->size(12);
                $font->color('#666666');
            });
            
            return $img->encode('png');
            
        } catch (Exception $e) {
            // Si hay error con Intervention Image, crear una imagen simple
            return $this->crearImagenSimple($resultados);
        }
    }
    
    private function crearImagenSimple($resultados)
    {
        // Fallback: crear imagen básica con GD
        $imagen = imagecreate(800, 600);
        $blanco = imagecolorallocate($imagen, 255, 255, 255);
        $negro = imagecolorallocate($imagen, 0, 0, 0);
        
        imagestring($imagen, 5, 250, 50, 'Resultados de Calculos', $negro);
        imagestring($imagen, 3, 50, 100, 'Imagen generada con GD', $negro);
        
        ob_start();
        imagepng($imagen);
        $contenido = ob_get_clean();
        imagedestroy($imagen);
        
        return $contenido;
    }
}