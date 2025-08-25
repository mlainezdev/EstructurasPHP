# Ejercicios de Lógica PHP - Interfaz Gráfica

Una aplicación web interactiva que resuelve 4 ejercicios de lógica en PHP con una interfaz gráfica moderna y responsive.

## Ejercicios Incluidos

### 1. Lista Invertida
- **Objetivo**: Invertir el orden de los elementos en un array de números
- **Entrada**: Array de números separados por comas
- **Salida**: Array con elementos en orden inverso

### 2. Suma de Números Pares
- **Objetivo**: Sumar todos los números pares en un array de enteros
- **Entrada**: Array de números enteros separados por comas
- **Salida**: Suma total de números pares + análisis detallado

### 3. Frecuencia de Caracteres
- **Objetivo**: Contar la frecuencia de cada carácter en una cadena
- **Entrada**: Cadena de texto
- **Salida**: Tabla de frecuencias con estadísticas

### 4. Pirámide de Asteriscos
- **Objetivo**: Generar un patrón de asteriscos en forma de pirámide usando bucles anidados
- **Entrada**: Altura de la pirámide (1-10)
- **Salida**: Pirámide de asteriscos y números

## Requisitos

- **PHP 7.4+** (recomendado PHP 8.0+)
- **Servidor web** (Apache, Nginx, o servidor integrado de PHP)
- **Navegador web moderno** (Chrome, Firefox, Safari, Edge)

## Instalación y Uso

### Opción 1: Servidor Integrado de PHP (Recomendado)

1. **Abrir terminal en la carpeta del proyecto**
2. **Ejecutar el servidor PHP:**
   ```bash
   php -S localhost:8000
   ```
3. **Abrir navegador en:**
   ```
   http://localhost:8000
   ```

### Opción 2: XAMPP/WAMP/MAMP

1. **Copiar archivos** a la carpeta `htdocs` (XAMPP) o `www` (WAMP/MAMP)
2. **Iniciar Apache** desde el panel de control
3. **Acceder desde el navegador:**
   ```
   http://localhost/EjerciciosPHP
   ```

### Opción 3: Servidor Local con Apache/Nginx

1. **Configurar virtual host** apuntando al directorio del proyecto
2. **Reiniciar servidor web**
3. **Acceder desde el dominio configurado**

## Estructura de Archivos

```
EjerciciosPHP/
├── index.html          # Interfaz principal
├── styles.css          # Estilos CSS
├── script.js           # JavaScript para interactividad
├── ejercicio1.php      # Lógica del ejercicio 1
├── ejercicio2.php      # Lógica del ejercicio 2
├── ejercicio3.php      # Lógica del ejercicio 3
├── ejercicio4.php      # Lógica del ejercicio 4
└── README.md           # Este archivo
```

## Características

### Interfaz Gráfica
- **Diseño moderno** con gradientes y sombras
- **Responsive** para móviles y tablets
- **Navegación por pestañas** entre ejercicios
- **Feedback visual** con loading y estados de éxito/error

### Funcionalidades
- **Validación de entrada** en tiempo real
- **Ejecución asíncrona** via AJAX/Fetch
- **Resultados detallados** con explicaciones
- **Códigos de ejemplo** PHP mostrados
- **Estadísticas** y análisis de datos

### Tecnologías Utilizadas
- **HTML5** para estructura
- **CSS3** con Flexbox y Grid
- **JavaScript ES6+** para interactividad
- **PHP 8** para lógica backend
- **Fetch API** para comunicación asíncrona

## Responsive Design

La aplicación está optimizada para:
- **Desktop** (1200px+)
- **Tablet** (768px - 1199px)
- **Mobile** (hasta 767px)

## Ejemplos de Uso

### Ejercicio 1 - Lista Invertida
```
Entrada: 1,2,3,4,5
Salida: [5, 4, 3, 2, 1]
```

### Ejercicio 2 - Suma Pares
```
Entrada: 1,2,3,4,5,6,7,8
Salida: 2 + 4 + 6 + 8 = 20
```

### Ejercicio 3 - Frecuencia
```
Entrada: "programacion"
Salida: r:2, a:2, o:2, p:1, g:1, m:1, c:1, i:1, n:1
```

### Ejercicio 4 - Pirámide
```
Entrada: 5
Salida:
    *
   ***
  *****
 *******
*********
```

## Solución de Problemas

### Error: "No se puede conectar"
- Verificar que PHP esté instalado: `php --version`
- Asegurar que el servidor esté ejecutándose
- Comprobar que el puerto no esté en uso

### Error: "Archivo no encontrado"
- Verificar que todos los archivos estén en la misma carpeta
- Comprobar permisos de lectura en archivos PHP
- Asegurar que el servidor web tenga acceso al directorio

### Error: "Función no definida"
- Verificar versión de PHP (mínimo 7.4)
- Asegurar que las extensiones necesarias estén habilitadas

## Conceptos de Programación Cubiertos

- **Arrays y manipulación de datos**
- **Bucles (for, foreach)**
- **Bucles anidados**
- **Validación de entrada**
- **Funciones personalizadas**
- **Arrays asociativos**
- **Manejo de errores**
- **Comunicación cliente-servidor**
- **AJAX/Fetch API**
- **Responsive Web Design**

## Notas Técnicas

- Los archivos PHP usan `header('Content-Type: text/plain')` para mejor visualización
- JavaScript utiliza `async/await` para llamadas asíncronas
- CSS utiliza Flexbox y Grid para layouts responsive
- Validación tanto en frontend como backend
- Manejo de errores comprehensive

## Mejoras Futuras

- [ ] Agregar más ejercicios
- [ ] Implementar persistencia de datos
- [ ] Añadir modo oscuro
- [ ] Exportar resultados a PDF
- [ ] Añadir tests unitarios
- [ ] Implementar API REST

---

**Desarrollado para aprender PHP y programación web**
