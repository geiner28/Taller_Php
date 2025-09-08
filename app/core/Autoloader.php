<?php

namespace App\Core;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register(function ($class) {
            // Convertir namespace a ruta de archivo
            $prefix = 'App\\';
            $baseDir = __DIR__ . '/../';
            
            // Verificar si la clase usa el prefijo del namespace
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                // No es nuestro namespace, continuar
                return;
            }
            
            // Obtener el nombre relativo de la clase
            $relativeClass = substr($class, $len);
            
            // Reemplazar el namespace con la estructura de directorios
            $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
            
            // Si el archivo existe, incluirlo
            if (file_exists($file)) {
                require_once $file;
            }
        });
    }
}