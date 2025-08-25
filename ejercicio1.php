<?php
/**
 * Ejercicio 1: Problema de Lista Invertida
 * Toma un array de números y devuelve una nueva lista con los elementos en orden inverso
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
    
    // Validar que todos los elementos sean números
    $validNumbers = [];
    foreach ($numbers as $num) {
        if (is_numeric($num)) {
            $validNumbers[] = (float)$num;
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
    
    // Invertir el array usando array_reverse()
    $reversedArray = array_reverse($validNumbers);
    
    // También mostrar implementación manual
    $manualReversed = [];
    for ($i = count($validNumbers) - 1; $i >= 0; $i--) {
        $manualReversed[] = $validNumbers[$i];
    }
    
    // Formatear la salida
    echo "RESULTADO DEL EJERCICIO 1: LISTA INVERTIDA\n";
    echo "==========================================\n\n";
    
    echo "Array original:\n";
    echo "   [" . implode(', ', $validNumbers) . "]\n\n";
    
    echo "Array invertido:\n";
    echo "   [" . implode(', ', $reversedArray) . "]\n\n";
    
    echo "Detalles del proceso:\n";
    echo "   • Elementos originales: " . count($validNumbers) . "\n";
    echo "   • Primer elemento: " . $validNumbers[0] . " → Último elemento: " . $reversedArray[count($reversedArray)-1] . "\n";
    echo "   • Último elemento: " . $validNumbers[count($validNumbers)-1] . " → Primer elemento: " . $reversedArray[0] . "\n\n";
    
    echo "Métodos utilizados:\n";
    echo "   1. Función PHP array_reverse(): [" . implode(', ', $reversedArray) . "]\n";
    echo "   2. Implementación manual (bucle): [" . implode(', ', $manualReversed) . "]\n\n";
    
    echo "Código PHP utilizado:\n";
    echo "   \$reversedArray = array_reverse(\$originalArray);\n";
    
} catch (Exception $e) {
    echo "Error inesperado: " . $e->getMessage();
}
?>
