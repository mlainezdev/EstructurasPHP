<?php
/**
 * Ejercicio 4: Problema de Bucle Anidado
 * Utiliza bucles anidados para imprimir un patrón de asteriscos en forma de pirámide
 */

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Error: Método no permitido. Use POST.";
    exit;
}

if (!isset($_POST['height']) || empty(trim($_POST['height']))) {
    echo "Error: No se proporcionó una altura válida.";
    exit;
}

try {
    // Obtener y validar la entrada
    $height = (int)trim($_POST['height']);
    
    if ($height < 1 || $height > 10) {
        echo "Error: La altura debe estar entre 1 y 10.";
        exit;
    }
    
    // Función para generar pirámide
    function generatePyramid($height) {
        $pyramid = [];
        
        for ($i = 1; $i <= $height; $i++) {
            $line = '';
            
            // Agregar espacios para centrar
            $spaces = $height - $i;
            for ($j = 0; $j < $spaces; $j++) {
                $line .= ' ';
            }
            
            // Agregar asteriscos
            $stars = 2 * $i - 1;
            for ($k = 0; $k < $stars; $k++) {
                $line .= '*';
            }
            
            $pyramid[] = $line;
        }
        
        return $pyramid;
    }
    
    // Función para generar pirámide con números
    function generateNumberPyramid($height) {
        $pyramid = [];
        
        for ($i = 1; $i <= $height; $i++) {
            $line = '';
            
            // Agregar espacios para centrar
            $spaces = $height - $i;
            for ($j = 0; $j < $spaces; $j++) {
                $line .= ' ';
            }
            
            // Agregar números
            for ($k = 1; $k <= $i; $k++) {
                $line .= $k . ' ';
            }
            
            $pyramid[] = rtrim($line);
        }
        
        return $pyramid;
    }
    
    // Generar las pirámides
    $starPyramid = generatePyramid($height);
    $numberPyramid = generateNumberPyramid($height);
    
    // Formatear la salida
    echo "RESULTADO DEL EJERCICIO 4: BUCLE ANIDADO - PIRÁMIDE\n";
    echo "====================================================\n\n";
    
    echo "Pirámide de asteriscos (Altura: $height):\n\n";
    foreach ($starPyramid as $index => $line) {
        $lineNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
        echo "$lineNumber: $line\n";
    }
    
    echo "\nPirámide de números (Altura: $height):\n\n";
    foreach ($numberPyramid as $index => $line) {
        $lineNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
        echo "$lineNumber: $line\n";
    }
    
    echo "\nAnálisis de la pirámide:\n";
    echo "   • Altura: $height líneas\n";
    echo "   • Base: " . (2 * $height - 1) . " asteriscos\n";
    echo "   • Total de asteriscos: " . ($height * $height) . "\n";
    echo "   • Espacios en la primera línea: " . ($height - 1) . "\n";
    echo "   • Forma: Pirámide centrada\n\n";
    
    echo "Detalles técnicos:\n";
    echo "   Para cada línea i (desde 1 hasta $height):\n";
    echo "   • Espacios a la izquierda: " . $height . " - i\n";
    echo "   • Cantidad de asteriscos: 2 * i - 1\n";
    echo "   • Patrón: simétrico y centrado\n\n";
    
    echo "Código PHP utilizado (bucles anidados):\n";
    echo "   for (\$i = 1; \$i <= \$height; \$i++) {\n";
    echo "       // Espacios para centrar\n";
    echo "       for (\$j = 0; \$j < (\$height - \$i); \$j++) {\n";
    echo "           echo ' ';\n";
    echo "       }\n";
    echo "       // Asteriscos\n";
    echo "       for (\$k = 0; \$k < (2 * \$i - 1); \$k++) {\n";
    echo "           echo '*';\n";
    echo "       }\n";
    echo "       echo \"\\n\";\n";
    echo "   }\n";
    
} catch (Exception $e) {
    echo "Error inesperado: " . $e->getMessage();
}
?>
