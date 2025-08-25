<?php
/**
 * Ejercicio 3: Problema de Frecuencia de Caracteres
 * Implementa una función que tome una cadena y devuelva un array asociativo
 * con la frecuencia de cada carácter
 */

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Error: Método no permitido. Use POST.";
    exit;
}

if (!isset($_POST['text']) || empty(trim($_POST['text']))) {
    echo "Error: No se proporcionó un texto válido.";
    exit;
}

try {
    // Obtener y limpiar la entrada
    $text = trim($_POST['text']);
    
    // Función para calcular frecuencia de caracteres
    function calculateCharacterFrequency($string) {
        $frequency = [];
        $length = strlen($string);
        
        for ($i = 0; $i < $length; $i++) {
            $char = $string[$i];
            
            if (isset($frequency[$char])) {
                $frequency[$char]++;
            } else {
                $frequency[$char] = 1;
            }
        }
        
        return $frequency;
    }
    
    // Calcular frecuencia
    $frequency = calculateCharacterFrequency($text);
    
    // Separar por tipos de caracteres
    $letters = [];
    $numbers = [];
    $spaces = [];
    $special = [];
    
    foreach ($frequency as $char => $count) {
        if (ctype_alpha($char)) {
            $letters[$char] = $count;
        } elseif (ctype_digit($char)) {
            $numbers[$char] = $count;
        } elseif ($char === ' ') {
            $spaces[$char] = $count;
        } else {
            $special[$char] = $count;
        }
    }
    
    // Ordenar por frecuencia (mayor a menor)
    arsort($frequency);
    
    // Formatear la salida
    echo "RESULTADO DEL EJERCICIO 3: FRECUENCIA DE CARACTERES\n";
    echo "====================================================\n\n";
    
    echo "Texto analizado:\n";
    echo "   \"$text\"\n";
    echo "   Longitud: " . strlen($text) . " caracteres\n\n";
    
    echo "Frecuencia de caracteres (ordenada por cantidad):\n";
    echo "   ┌─────────────┬─────────────┬─────────────┐\n";
    echo "   │  Carácter   │ Frecuencia  │ Porcentaje  │\n";
    echo "   ├─────────────┼─────────────┼─────────────┤\n";
    
    $totalChars = strlen($text);
    foreach ($frequency as $char => $count) {
        $percentage = round(($count / $totalChars) * 100, 1);
        $displayChar = ($char === ' ') ? '[espacio]' : $char;
        $displayChar = str_pad($displayChar, 9, ' ', STR_PAD_BOTH);
        $countStr = str_pad($count, 9, ' ', STR_PAD_BOTH);
        $percentStr = str_pad($percentage . '%', 9, ' ', STR_PAD_BOTH);
        
        echo "   │ $displayChar │ $countStr │ $percentStr │\n";
    }
    echo "   └─────────────┴─────────────┴─────────────┘\n\n";
    
    // Mostrar estadísticas por categorías
    if (!empty($letters)) {
        echo "Letras encontradas:\n";
        foreach ($letters as $char => $count) {
            echo "   '$char': $count veces\n";
        }
        echo "\n";
    }
    
    if (!empty($numbers)) {
        echo "Números encontrados:\n";
        foreach ($numbers as $char => $count) {
            echo "   '$char': $count veces\n";
        }
        echo "\n";
    }
    
    if (!empty($spaces)) {
        echo "Espacios encontrados:\n";
        echo "   Espacios: " . $spaces[' '] . " veces\n\n";
    }
    
    if (!empty($special)) {
        echo "Caracteres especiales encontrados:\n";
        foreach ($special as $char => $count) {
            echo "   '$char': $count veces\n";
        }
        echo "\n";
    }
    
    echo "Resumen estadístico:\n";
    echo "   • Caracteres únicos: " . count($frequency) . "\n";
    echo "   • Carácter más frecuente: '" . key($frequency) . "' (" . current($frequency) . " veces)\n";
    echo "   • Total de caracteres: $totalChars\n\n";
    
    echo "Código PHP utilizado:\n";
    echo "   \$frequency = [];\n";
    echo "   for (\$i = 0; \$i < strlen(\$text); \$i++) {\n";
    echo "       \$char = \$text[\$i];\n";
    echo "       \$frequency[\$char] = (\$frequency[\$char] ?? 0) + 1;\n";
    echo "   }\n";
    
} catch (Exception $e) {
    echo "Error inesperado: " . $e->getMessage();
}
?>
