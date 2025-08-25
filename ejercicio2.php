<?php
/**
 * Ejercicio 2: Problema de Suma de Números Pares
 * Suma todos los números pares en un array de números enteros
 */

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Error: Método no permitido. Use POST.";
    exit;
}

if (!isset($_POST['array']) || empty(trim($_POST['array']))) {
    echo "Error: No se proporcionó un array válido.";
    exit;
}

try {
    // Obtener y limpiar la entrada
    $input = trim($_POST['array']);
    
    // Convertir la cadena en array de números
    $numbers = array_map('trim', explode(',', $input));
    
    // Validar que todos los elementos sean números enteros
    $validNumbers = [];
    foreach ($numbers as $num) {
        if (is_numeric($num)) {
            $intNum = (int)$num;
            $validNumbers[] = $intNum;
        } else {
            echo "Error: '$num' no es un número válido.";
            exit;
        }
    }
    
    // Si no hay números válidos
    if (empty($validNumbers)) {
        echo "Error: No se encontraron números válidos en la entrada.";
        exit;
    }
    
    // Encontrar números pares y calcular la suma
    $evenNumbers = [];
    $sumEven = 0;
    $oddNumbers = [];
    
    foreach ($validNumbers as $number) {
        if ($number % 2 == 0) {
            $evenNumbers[] = $number;
            $sumEven += $number;
        } else {
            $oddNumbers[] = $number;
        }
    }
    
    // Formatear la salida
    echo "RESULTADO DEL EJERCICIO 2: SUMA DE NÚMEROS PARES\n";
    echo "================================================\n\n";
    
    echo "Array original:\n";
    echo "   [" . implode(', ', $validNumbers) . "]\n\n";
    
    if (!empty($evenNumbers)) {
        echo "Números pares encontrados:\n";
        echo "   [" . implode(', ', $evenNumbers) . "]\n\n";
        
        echo "Suma de números pares:\n";
        $calculation = implode(' + ', $evenNumbers);
        echo "   $calculation = $sumEven\n\n";
    } else {
        echo "No se encontraron números pares en el array.\n\n";
    }
    
    if (!empty($oddNumbers)) {
        echo "Números impares (no sumados):\n";
        echo "   [" . implode(', ', $oddNumbers) . "]\n\n";
    }
    
    echo "Estadísticas:\n";
    echo "   • Total de números: " . count($validNumbers) . "\n";
    echo "   • Números pares: " . count($evenNumbers) . "\n";
    echo "   • Números impares: " . count($oddNumbers) . "\n";
    echo "   • Suma total de pares: $sumEven\n\n";
    
    echo "Código PHP utilizado:\n";
    echo "   foreach (\$numbers as \$number) {\n";
    echo "       if (\$number % 2 == 0) {\n";
    echo "           \$sumEven += \$number;\n";
    echo "       }\n";
    echo "   }\n";
    
} catch (Exception $e) {
    echo "Error inesperado: " . $e->getMessage();
}
?>
