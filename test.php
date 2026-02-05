<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test - BibliosMax</title>
</head>
<body>
    <h1>Prueba de Archivos JavaScript</h1>
    
    <div id="test-result"></div>
    
    <script>
        // Verificar que JavaScript funciona
        document.getElementById('test-result').innerHTML = '<p style="color: green;">✅ JavaScript está funcionando correctamente</p>';
        
        // Intentar cargar main.js
        var script1 = document.createElement('script');
        script1.src = 'js/main.js';
        script1.onerror = function() {
            document.getElementById('test-result').innerHTML += '<p style="color: red;">❌ Error al cargar js/main.js</p>';
        };
        script1.onload = function() {
            document.getElementById('test-result').innerHTML += '<p style="color: green;">✅ js/main.js cargado correctamente</p>';
        };
        document.body.appendChild(script1);
        
        // Intentar cargar dropdown.js
        var script2 = document.createElement('script');
        script2.src = 'js/dropdown.js';
        script2.onerror = function() {
            document.getElementById('test-result').innerHTML += '<p style="color: red;">❌ Error al cargar js/dropdown.js</p>';
        };
        script2.onload = function() {
            document.getElementById('test-result').innerHTML += '<p style="color: green;">✅ js/dropdown.js cargado correctamente</p>';
        };
        document.body.appendChild(script2);
    </script>
</body>
</html>
