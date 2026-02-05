<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico - BibliosMax</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background: #f5f5f5;
        }
        .test-box {
            background: white;
            padding: 2rem;
            margin: 1rem 0;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { color: #27ae60; font-weight: bold; }
        .error { color: #e74c3c; font-weight: bold; }
        pre {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 1rem;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>🔍 Diagnóstico de BibliosMax</h1>
    
    <div class="test-box">
        <h2>1. Rutas de Archivos</h2>
        <p><strong>Directorio actual:</strong> <?php echo __DIR__; ?></p>
        <p><strong>Archivo actual:</strong> <?php echo __FILE__; ?></p>
    </div>
    
    <div class="test-box">
        <h2>2. Verificación de Archivos</h2>
        <?php
        $archivos = [
            'css/style.css' => 'Estilos principales',
            'css/auth.css' => 'Estilos de autenticación',
            'css/dropdown.css' => 'Estilos de dropdowns',
            'js/main.js' => 'JavaScript principal',
            'js/dropdown.js' => 'JavaScript de dropdowns',
            'js/auth.js' => 'JavaScript de autenticación',
            'includes/config.php' => 'Configuración de BD',
            'includes/functions.php' => 'Funciones auxiliares',
        ];
        
        foreach ($archivos as $archivo => $descripcion) {
            $existe = file_exists($archivo);
            $clase = $existe ? 'success' : 'error';
            $icono = $existe ? '✅' : '❌';
            echo "<p class='$clase'>$icono <strong>$archivo</strong> - $descripcion</p>";
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>3. Conexión a Base de Datos</h2>
        <?php
        require_once 'includes/config.php';
        
        try {
            $db = Database::getInstance()->getConnection();
            echo "<p class='success'>✅ Conexión exitosa a MySQL</p>";
            
            // Probar consulta
            $stmt = $db->query("SELECT COUNT(*) as total FROM libros");
            $result = $stmt->fetch();
            echo "<p class='success'>✅ Base de datos 'bibliosmax' accesible</p>";
            echo "<p>📚 Total de libros en BD: <strong>{$result['total']}</strong></p>";
            
            $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
            $result = $stmt->fetch();
            echo "<p>👥 Total de usuarios: <strong>{$result['total']}</strong></p>";
            
        } catch (Exception $e) {
            echo "<p class='error'>❌ Error de conexión: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>4. Configuración de PHP</h2>
        <p><strong>Versión de PHP:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Extensión PDO:</strong> <?php echo extension_loaded('pdo') ? '<span class="success">✅ Instalada</span>' : '<span class="error">❌ No instalada</span>'; ?></p>
        <p><strong>Extensión PDO_MySQL:</strong> <?php echo extension_loaded('pdo_mysql') ? '<span class="success">✅ Instalada</span>' : '<span class="error">❌ No instalada</span>'; ?></p>
    </div>
    
    <div class="test-box">
        <h2>5. Test de JavaScript</h2>
        <button onclick="testJS()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">
            Probar JavaScript
        </button>
        <p id="js-result"></p>
    </div>
    
    <div class="test-box">
        <h2>6. Acciones</h2>
        <p><a href="index.php">← Volver al Inicio</a></p>
        <p><a href="catalog.php">Ver Catálogo</a></p>
    </div>
    
    <script>
        function testJS() {
            document.getElementById('js-result').innerHTML = '<span style="color: #27ae60; font-weight: bold;">✅ JavaScript funciona correctamente!</span>';
        }
        
        console.log('✅ Diagnóstico cargado correctamente');
        console.log('Ruta actual:', window.location.href);
    </script>
</body>
</html>
