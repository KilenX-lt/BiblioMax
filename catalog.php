<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

iniciar_sesion();
$usuario = obtener_usuario_actual();

// Obtener parámetros de filtrado y búsqueda
$genero = limpiar_entrada($_GET['genre'] ?? '');
$letra = limpiar_entrada($_GET['letter'] ?? '');
$fecha_desde = limpiar_entrada($_GET['date_from'] ?? '');
$fecha_hasta = limpiar_entrada($_GET['date_to'] ?? '');
$busqueda = limpiar_entrada($_GET['search'] ?? '');

try {
    $db = Database::getInstance()->getConnection();
    
    // Construir query con filtros
    $where = ['1=1'];
    $params = [];
    
    // Filtrar por restricción de edad
    if (!$usuario || !es_mayor_edad($usuario['edad'])) {
        $where[] = 'mayores_edad = 0';
    }
    
    // Filtro de búsqueda
    if ($busqueda) {
        $where[] = '(titulo LIKE ? OR autor LIKE ? OR genero LIKE ?)';
        $search_term = '%' . $busqueda . '%';
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    if ($genero) {
        $where[] = 'genero = ?';
        $params[] = $genero;
    }
    
    if ($letra) {
        $where[] = 'titulo LIKE ?';
        $params[] = $letra . '%';
    }
    
    if ($fecha_desde) {
        $where[] = 'fecha_publicacion >= ?';
        $params[] = $fecha_desde;
    }
    
    if ($fecha_hasta) {
        $where[] = 'fecha_publicacion <= ?';
        $params[] = $fecha_hasta;
    }
    
    $sql = "SELECT * FROM libros WHERE " . implode(' AND ', $where) . " ORDER BY titulo ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $libros = $stmt->fetchAll();
    
    // Obtener géneros para el filtro
    $stmt = $db->query("SELECT DISTINCT genero FROM libros ORDER BY genero");
    $generos = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
} catch (PDOException $e) {
    error_log("Error en catálogo: " . $e->getMessage());
    $libros = [];
    $generos = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - BibliosMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <style>
        .catalog-container {
            padding: 8rem 2rem 4rem;
            min-height: 100vh;
        }
        
        .catalog-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .catalog-header h1 {
            font-family: var(--font-display);
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .search-results-info {
            text-align: center;
            padding: 1rem;
            background: var(--bg-secondary);
            border-radius: 10px;
            margin-bottom: 2rem;
            color: var(--text-secondary);
        }
        
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .book-card {
            background: var(--bg-secondary);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all var(--transition-normal);
            cursor: pointer;
        }
        
        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px var(--shadow-hover);
        }
        
        .book-cover {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .book-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }
        
        .book-author {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .book-genre {
            display: inline-block;
            background: var(--bg-primary);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }
        
        .book-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-top: 1rem;
        }
        
        .book-free {
            color: var(--accent-color);
        }
        
        .book-restricted {
            background: #ffe5e5;
            color: #d32f2f;
            padding: 0.5rem;
            border-radius: 10px;
            font-size: 0.85rem;
            text-align: center;
            margin-top: 1rem;
        }
        
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }
        
        .no-results h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .filter-bar {
            background: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-item {
            flex: 1;
            min-width: 200px;
        }
        
        .filter-item label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-primary);
        }
        
        .filter-item select,
        .filter-item input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: var(--font-body);
        }
        
        .clear-filters {
            background: var(--bg-primary);
            color: var(--text-secondary);
            border: 2px solid var(--border-color);
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all var(--transition-normal);
        }
        
        .clear-filters:hover {
            border-color: var(--secondary-color);
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            Biblios<span>Max</span>
        </a>
        
        <div class="nav-controls">
            <div class="nav-icon" onclick="toggleDropdown('language-dropdown')">
                <span id="language-icon">🌐</span>
            </div>
            <div class="dropdown" id="language-dropdown">
                <div class="dropdown-content">
                    <a href="#" onclick="changeLanguage('es')">🇪🇸 Español</a>
                    <a href="#" onclick="changeLanguage('en')">🇬🇧 English</a>
                </div>
            </div>
            
            <div class="nav-icon" onclick="toggleTheme()">
                <span id="theme-icon">🌙</span>
            </div>
            
            <?php if ($usuario): ?>
                <div class="nav-icon user-menu-trigger" onclick="toggleDropdown('user-dropdown')">
                    <span>👤</span>
                </div>
                <div class="dropdown user-dropdown" id="user-dropdown">
                    <div class="dropdown-header">
                        <div class="user-avatar">
                            <?php echo mb_substr($usuario['nombre'], 0, 1); ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?php echo htmlspecialchars($usuario['usuario']); ?></div>
                            <div class="user-email"><?php echo htmlspecialchars($usuario['correo']); ?></div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-content">
                        <a href="account.php">⚙️ Cuenta</a>
                        <a href="library.php">📚 Mi Biblioteca</a>
                        <a href="#" onclick="logout()">🚪 Cerrar Sesión</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="auth.php" class="btn btn-primary">Iniciar Sesión</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="catalog-container">
        <div class="container">
            <div class="catalog-header">
                <h1>Catálogo de Libros</h1>
                <?php if ($busqueda): ?>
                    <div class="search-results-info">
                        🔍 Resultados para: <strong>"<?php echo htmlspecialchars($busqueda); ?>"</strong>
                        - <?php echo count($libros); ?> libro(s) encontrado(s)
                    </div>
                <?php else: ?>
                    <p>Explora nuestra colección de <?php echo count($libros); ?> libros</p>
                <?php endif; ?>
            </div>
            
            <!-- Barra de filtros -->
            <div class="filter-bar">
                <div class="filter-item">
                    <label>Género</label>
                    <select id="filter-genre">
                        <option value="">Todos</option>
                        <?php foreach ($generos as $g): ?>
                            <option value="<?php echo htmlspecialchars($g); ?>" <?php echo $genero === $g ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($g); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-item">
                    <label>Primera letra</label>
                    <select id="filter-letter">
                        <option value="">Todas</option>
                        <?php for($i = 65; $i <= 90; $i++): ?>
                            <option value="<?php echo chr($i); ?>" <?php echo $letra === chr($i) ? 'selected' : ''; ?>>
                                <?php echo chr($i); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="filter-item">
                    <button class="clear-filters" onclick="window.location.href='catalog.php'">
                        🔄 Limpiar Filtros
                    </button>
                </div>
                
                <div class="filter-item">
                    <button class="btn btn-primary" onclick="applyFilters()" style="width: 100%;">
                        ✓ Aplicar Filtros
                    </button>
                </div>
            </div>
            
            <!-- Grid de libros -->
            <?php if (count($libros) > 0): ?>
                <div class="books-grid">
                    <?php foreach ($libros as $libro): ?>
                        <div class="book-card" onclick="alert('Funcionalidad de ver libro próximamente. ID: <?php echo $libro['id']; ?>')">
                            <div class="book-cover">📚</div>
                            <div class="book-title"><?php echo htmlspecialchars($libro['titulo']); ?></div>
                            <div class="book-author"><?php echo htmlspecialchars($libro['autor']); ?></div>
                            <span class="book-genre"><?php echo htmlspecialchars($libro['genero']); ?></span>
                            
                            <?php if ($libro['es_gratis']): ?>
                                <div class="book-price book-free">GRATIS</div>
                            <?php else: ?>
                                <div class="book-price"><?php echo formatear_precio($libro['precio']); ?></div>
                            <?php endif; ?>
                            
                            <?php if ($libro['mayores_edad'] && (!$usuario || !es_mayor_edad($usuario['edad']))): ?>
                                <div class="book-restricted">🔞 Solo mayores de 18</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <h2>😕 No se encontraron libros</h2>
                    <?php if ($busqueda): ?>
                        <p>No hay resultados para "<?php echo htmlspecialchars($busqueda); ?>"</p>
                        <p>Intenta con otros términos de búsqueda</p>
                    <?php else: ?>
                        <p>Intenta con otros filtros o <a href="catalog.php">explora todo el catálogo</a></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/simple.js"></script>
    <script>
        function applyFilters() {
            const genre = document.getElementById('filter-genre').value;
            const letter = document.getElementById('filter-letter').value;
            
            const params = new URLSearchParams();
            if (genre) params.append('genre', genre);
            if (letter) params.append('letter', letter);
            
            const queryString = params.toString();
            window.location.href = queryString ? 'catalog.php?' + queryString : 'catalog.php';
        }
    </script>
</body>
</html>
