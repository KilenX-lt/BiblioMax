<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

iniciar_sesion();

// Verificar que el usuario esté logueado
if (!esta_logueado()) {
    redireccionar('auth.php');
}

$usuario = obtener_usuario_actual();
$categoria_actual = $_GET['cat'] ?? 'todos';

try {
    $db = Database::getInstance()->getConnection();
    
    // Obtener libros según categoría
    if ($categoria_actual === 'todos') {
        $sql = "
            SELECT l.*, mb.categoria, mb.fecha_agregado
            FROM libros l
            INNER JOIN mi_biblioteca mb ON l.id = mb.libro_id
            WHERE mb.usuario_id = ?
            ORDER BY mb.fecha_agregado DESC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuario['id']]);
    } else {
        $sql = "
            SELECT l.*, mb.categoria, mb.fecha_agregado
            FROM libros l
            INNER JOIN mi_biblioteca mb ON l.id = mb.libro_id
            WHERE mb.usuario_id = ? AND mb.categoria = ?
            ORDER BY mb.fecha_agregado DESC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuario['id'], $categoria_actual]);
    }
    
    $libros = $stmt->fetchAll();
    
    // Obtener contadores por categoría
    $stmt = $db->prepare("
        SELECT 
            categoria,
            COUNT(*) as total
        FROM mi_biblioteca
        WHERE usuario_id = ?
        GROUP BY categoria
    ");
    $stmt->execute([$usuario['id']]);
    $contadores = [];
    while ($row = $stmt->fetch()) {
        $contadores[$row['categoria']] = $row['total'];
    }
    
} catch (PDOException $e) {
    error_log("Error en biblioteca: " . $e->getMessage());
    $libros = [];
    $contadores = [];
}

$total_libros = array_sum($contadores);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Biblioteca - BibliosMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <style>
        .library-container {
            padding: 8rem 2rem 4rem;
            min-height: 100vh;
        }
        
        .library-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .library-header h1 {
            font-family: var(--font-display);
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .library-stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        
        .stat-item {
            background: var(--bg-secondary);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px var(--shadow);
            text-align: center;
            min-width: 150px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        .category-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
        }
        
        .category-tab {
            padding: 1rem 2rem;
            border-radius: 30px;
            background: var(--bg-secondary);
            border: 2px solid var(--border-color);
            cursor: pointer;
            transition: all var(--transition-normal);
            white-space: nowrap;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 500;
        }
        
        .category-tab:hover {
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .category-tab.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .book-card {
            background: var(--bg-secondary);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px var(--shadow);
            transition: all var(--transition-normal);
            position: relative;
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
        
        .book-category-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        
        .badge-ver_mas_tarde {
            background: #3498db;
            color: white;
        }
        
        .badge-vistos {
            background: #27ae60;
            color: white;
        }
        
        .badge-favoritos {
            background: #e74c3c;
            color: white;
        }
        
        .badge-carrito {
            background: #f39c12;
            color: white;
        }
        
        .book-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .book-action-btn {
            flex: 1;
            padding: 0.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all var(--transition-normal);
            font-size: 0.85rem;
        }
        
        .btn-view {
            background: var(--secondary-color);
            color: white;
        }
        
        .btn-remove {
            background: var(--bg-primary);
            color: var(--text-secondary);
        }
        
        .btn-view:hover {
            background: var(--accent-color);
        }
        
        .btn-remove:hover {
            background: #e74c3c;
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }
        
        .empty-state h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .empty-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .library-stats {
                flex-direction: column;
                align-items: center;
            }
            
            .category-tabs {
                flex-direction: column;
            }
            
            .category-tab {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">Biblios<span>Max</span></a>
        <div class="nav-controls">
            <div class="nav-icon" onclick="toggleDropdown('language-dropdown')">
                <span>🌐</span>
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
            
            <div class="nav-icon" onclick="toggleDropdown('user-dropdown')">
                <span>👤</span>
            </div>
            <div class="dropdown" id="user-dropdown">
                <div class="dropdown-header">
                    <div class="user-avatar"><?php echo mb_substr($usuario['nombre'], 0, 1); ?></div>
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
        </div>
    </nav>

    <div class="library-container">
        <div class="container">
            <div class="library-header">
                <h1>Mi Biblioteca</h1>
                <p>Gestiona tu colección personal de libros</p>
            </div>
            
            <div class="library-stats">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total_libros; ?></div>
                    <div class="stat-label">Total de Libros</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $contadores['favoritos'] ?? 0; ?></div>
                    <div class="stat-label">Favoritos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $contadores['vistos'] ?? 0; ?></div>
                    <div class="stat-label">Leídos</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $contadores['carrito'] ?? 0; ?></div>
                    <div class="stat-label">En Carrito</div>
                </div>
            </div>
            
            <div class="category-tabs">
                <a href="library.php?cat=todos" class="category-tab <?php echo $categoria_actual === 'todos' ? 'active' : ''; ?>">
                    📚 Todos (<?php echo $total_libros; ?>)
                </a>
                <a href="library.php?cat=ver_mas_tarde" class="category-tab <?php echo $categoria_actual === 'ver_mas_tarde' ? 'active' : ''; ?>">
                    🕒 Ver Más Tarde (<?php echo $contadores['ver_mas_tarde'] ?? 0; ?>)
                </a>
                <a href="library.php?cat=vistos" class="category-tab <?php echo $categoria_actual === 'vistos' ? 'active' : ''; ?>">
                    ✅ Leídos (<?php echo $contadores['vistos'] ?? 0; ?>)
                </a>
                <a href="library.php?cat=favoritos" class="category-tab <?php echo $categoria_actual === 'favoritos' ? 'active' : ''; ?>">
                    ❤️ Favoritos (<?php echo $contadores['favoritos'] ?? 0; ?>)
                </a>
                <a href="library.php?cat=carrito" class="category-tab <?php echo $categoria_actual === 'carrito' ? 'active' : ''; ?>">
                    🛒 Carrito (<?php echo $contadores['carrito'] ?? 0; ?>)
                </a>
            </div>
            
            <?php if (count($libros) > 0): ?>
                <div class="books-grid">
                    <?php foreach ($libros as $libro): ?>
                        <div class="book-card">
                            <div class="book-cover">📚</div>
                            <div class="book-title"><?php echo htmlspecialchars($libro['titulo']); ?></div>
                            <div class="book-author"><?php echo htmlspecialchars($libro['autor']); ?></div>
                            
                            <?php
                            $badge_labels = [
                                'ver_mas_tarde' => 'Ver Más Tarde',
                                'vistos' => 'Leído',
                                'favoritos' => 'Favorito',
                                'carrito' => 'En Carrito'
                            ];
                            ?>
                            <span class="book-category-badge badge-<?php echo $libro['categoria']; ?>">
                                <?php echo $badge_labels[$libro['categoria']]; ?>
                            </span>
                            
                            <div class="book-actions">
                                <button class="book-action-btn btn-view" onclick="window.location.href='book.php?id=<?php echo $libro['id']; ?>'">
                                    Ver Libro
                                </button>
                                <button class="book-action-btn btn-remove" onclick="removerLibro(<?php echo $libro['id']; ?>, '<?php echo $libro['categoria']; ?>')">
                                    Quitar
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📚</div>
                    <h2>Tu biblioteca está vacía</h2>
                    <p>
                        <?php if ($categoria_actual === 'todos'): ?>
                            Aún no has agregado ningún libro a tu biblioteca.
                        <?php else: ?>
                            No tienes libros en esta categoría.
                        <?php endif; ?>
                    </p>
                    <a href="catalog.php" class="btn btn-primary" style="margin-top: 2rem;">
                        Explorar Catálogo
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/simple.js"></script>
    <script>
        function removerLibro(libroId, categoria) {
            if (confirm('¿Estás seguro de que quieres quitar este libro de tu biblioteca?')) {
                // Aquí iría la llamada AJAX para eliminar el libro
                alert('Funcionalidad de eliminación próximamente. Por ahora, recarga la página.');
                // Temporal: recargar la página
                location.reload();
            }
        }
    </script>
</body>
</html>
