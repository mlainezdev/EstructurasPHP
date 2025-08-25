// Función para mostrar/ocultar ejercicios
function showExercise(exerciseNumber) {
    // Ocultar todos los ejercicios
    const exercises = document.querySelectorAll('.exercise-container');
    exercises.forEach(exercise => exercise.classList.remove('active'));
    
    // Mostrar el ejercicio seleccionado
    document.getElementById(`exercise${exerciseNumber}`).classList.add('active');
    
    // Actualizar botones de navegación
    const navButtons = document.querySelectorAll('.nav-btn');
    navButtons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

// Función para mostrar loading
function showLoading(resultId) {
    document.getElementById(resultId).innerHTML = '<div class="loading"></div> Procesando...';
}

// Función para mostrar resultados
function showResult(resultId, content, isError = false) {
    const resultDiv = document.getElementById(resultId);
    resultDiv.innerHTML = content;
    resultDiv.className = `result-box ${isError ? 'error' : 'success'}`;
}

// Ejercicio 1: Lista Invertida
async function executeExercise1() {
    const input = document.getElementById('array1').value.trim();
    
    if (!input) {
        showResult('result1', 'Por favor, ingresa algunos números.', true);
        return;
    }
    
    showLoading('result1');
    
    try {
        const response = await fetch('ejercicio1.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `array=${encodeURIComponent(input)}`
        });
        
        const result = await response.text();
        showResult('result1', result);
    } catch (error) {
        showResult('result1', 'Error al procesar la solicitud: ' + error.message, true);
    }
}

// Ejercicio 2: Suma de Números Pares
async function executeExercise2() {
    const input = document.getElementById('array2').value.trim();
    
    if (!input) {
        showResult('result2', 'Por favor, ingresa algunos números.', true);
        return;
    }
    
    showLoading('result2');
    
    try {
        const response = await fetch('ejercicio2.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `array=${encodeURIComponent(input)}`
        });
        
        const result = await response.text();
        showResult('result2', result);
    } catch (error) {
        showResult('result2', 'Error al procesar la solicitud: ' + error.message, true);
    }
}

// Ejercicio 3: Frecuencia de Caracteres
async function executeExercise3() {
    const input = document.getElementById('text3').value.trim();
    
    if (!input) {
        showResult('result3', 'Por favor, ingresa un texto.', true);
        return;
    }
    
    showLoading('result3');
    
    try {
        const response = await fetch('ejercicio3.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `text=${encodeURIComponent(input)}`
        });
        
        const result = await response.text();
        showResult('result3', result);
    } catch (error) {
        showResult('result3', 'Error al procesar la solicitud: ' + error.message, true);
    }
}

// Ejercicio 4: Pirámide de Asteriscos
async function executeExercise4() {
    const input = document.getElementById('height4').value.trim();
    
    if (!input || input < 1 || input > 10) {
        showResult('result4', 'Por favor, ingresa una altura entre 1 y 10.', true);
        return;
    }
    
    showLoading('result4');
    
    try {
        const response = await fetch('ejercicio4.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `height=${encodeURIComponent(input)}`
        });
        
        const result = await response.text();
        showResult('result4', result);
    } catch (error) {
        showResult('result4', 'Error al procesar la solicitud: ' + error.message, true);
    }
}

// Ejecutar ejercicios al presionar Enter
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('array1').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') executeExercise1();
    });
    
    document.getElementById('array2').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') executeExercise2();
    });
    
    document.getElementById('text3').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') executeExercise3();
    });
    
    document.getElementById('height4').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') executeExercise4();
    });
});
