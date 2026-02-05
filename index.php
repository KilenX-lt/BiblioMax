<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

iniciar_sesion();
$usuario = obtener_usuario_actual();

// Obtener estadísticas
$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT COUNT(*) as total FROM libros");
$total_libros = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(DISTINCT autor) as total FROM libros");
$total_autores = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
$total_usuarios = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BibliosMax - Tu Biblioteca Digital</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <style>
        /* Estilos para asegurar que los dropdowns funcionen */
        .nav-icon {
            position: relative;
        }
        
        .dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background-color: var(--bg-secondary);
            border-radius: 15px;
            box-shadow: 0 10px 40px var(--shadow);
            min-width: 250px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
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
            <!-- Selector de idioma -->
            <div class="nav-icon" onclick="toggleDropdown('language-dropdown')">
                <span id="language-icon">🌐</span>
            </div>
            <div class="dropdown" id="language-dropdown">
                <div class="dropdown-content">
                    <a href="#" onclick="changeLanguage('es')">🇪🇸 Español</a>
                    <a href="#" onclick="changeLanguage('en')">🇬🇧 English</a>
                    <a href="#" onclick="changeLanguage('fr')">🇫🇷 Français</a>
                    <a href="#" onclick="changeLanguage('de')">🇩🇪 Deutsch</a>
                </div>
            </div>
            
            <!-- Selector de tema -->
            <div class="nav-icon" onclick="toggleTheme()">
                <span id="theme-icon">🌙</span>
            </div>
            
            <!-- Usuario / Login -->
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>BibliosMax</h1>
            <p>Tu biblioteca digital con miles de libros al alcance de un clic</p>
            
            <!-- Buscador -->
            <div class="search-container">
                <div class="search-wrapper">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        id="search-input" 
                        placeholder="Buscar libros, autores, géneros..."
                        autocomplete="off"
                    >
                    <button class="filter-btn" onclick="showFilters()">⚙️</button>
                </div>
                
                <!-- Sugerencias de búsqueda -->
                <div class="search-suggestions" id="search-suggestions"></div>
            </div>
        </div>
    </section>

    <!-- Sección de estadísticas -->
    <section class="info-section">
        <div class="container">
            <h2>Nuestra Biblioteca en Números</h2>
            <p>Miles de lectores confían en nosotros para su entretenimiento y aprendizaje</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">📚</div>
                    <h3><?php echo number_format($total_libros); ?></h3>
                    <p>Libros Disponibles</p>
                </div>
                
                <div class="stat-card">
                    <div class="icon">✍️</div>
                    <h3><?php echo number_format($total_autores); ?></h3>
                    <p>Autores Destacados</p>
                </div>
                
                <div class="stat-card">
                    <div class="icon">👥</div>
                    <h3><?php echo number_format($total_usuarios); ?></h3>
                    <p>Lectores Activos</p>
                </div>
                
                <div class="stat-card">
                    <div class="icon">🌟</div>
                    <h3>24/7</h3>
                    <p>Disponibilidad</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Acerca de -->
    <section class="info-section" style="background-color: var(--bg-secondary);">
        <div class="container">
            <h2>¿Qué es BibliosMax?</h2>
            <p>
                BibliosMax es tu biblioteca digital de confianza, donde encontrarás una extensa 
                colección de libros de todos los géneros. Desde clásicos de la literatura hasta 
                los bestsellers más recientes, tenemos algo para cada lector.
            </p>
            <p>
                Con nuestra plataforma intuitiva, puedes buscar, guardar y leer tus libros 
                favoritos desde cualquier dispositivo. Además, ofrecemos tanto libros gratuitos 
                como opciones premium para que elijas lo que mejor se adapte a tus necesidades.
            </p>
            
            <div style="margin-top: 3rem;">
                <?php if (!$usuario): ?>
                    <a href="auth.php" class="btn btn-primary" style="margin-right: 1rem;">
                        Comenzar Ahora
                    </a>
                <?php endif; ?>
                <a href="catalog.php" class="btn btn-secondary">
                    Explorar Catálogo
                </a>
            </div>
        </div>
    </section>

    <!-- Sección de Contacto -->
    <section class="info-section">
        <div class="container">
            <h2>Contacto y Soporte</h2>
            <p>¿Tienes preguntas? Estamos aquí para ayudarte</p>
            
            <div class="stats-grid" style="margin-top: 2rem;">
                <div class="stat-card">
                    <div class="icon">📧</div>
                    <h3>Email</h3>
                    <p>soporte@bibliosmax.com</p>
                </div>
                
                <div class="stat-card">
                    <div class="icon">💬</div>
                    <h3>Chat en Vivo</h3>
                    <p>Disponible 24/7</p>
                </div>
                
                <div class="stat-card">
                    <div class="icon">📱</div>
                    <h3>Redes Sociales</h3>
                    <p>@BibliosMax</p>
                </div>
                
                <div class="stat-card">
                    <div class="icon">🔒</div>
                    <h3>Seguridad</h3>
                    <p>Tus datos protegidos</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="about.php">Acerca de</a>
                <a href="terms.php">Términos de Servicio</a>
                <a href="privacy.php">Política de Privacidad</a>
                <a href="contact.php">Contacto</a>
                <a href="help.php">Ayuda</a>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> BibliosMax. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Modal de filtros -->
    <div class="modal-overlay" id="filter-modal">
        <div class="modal-content filter-modal">
            <div class="modal-header">
                <h2>Filtrar Búsqueda</h2>
                <button class="close-btn" onclick="closeFilters()">✕</button>
            </div>
            
            <div class="filter-section">
                <label>Género</label>
                <select id="filter-genre">
                    <option value="">Todos los géneros</option>
                    <option value="Ficción">Ficción</option>
                    <option value="No Ficción">No Ficción</option>
                    <option value="Ciencia Ficción">Ciencia Ficción</option>
                    <option value="Fantasía">Fantasía</option>
                    <option value="Romance">Romance</option>
                    <option value="Misterio">Misterio</option>
                    <option value="Terror">Terror</option>
                </select>
            </div>
            
            <div class="filter-section">
                <label>Primera letra del título</label>
                <select id="filter-letter">
                    <option value="">Todas</option>
                    <?php for($i = 65; $i <= 90; $i++): ?>
                        <option value="<?php echo chr($i); ?>"><?php echo chr($i); ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <div class="filter-section">
                <label>Fecha de publicación</label>
                <div style="display: flex; gap: 1rem;">
                    <input type="date" id="filter-date-from" placeholder="Desde">
                    <input type="date" id="filter-date-to" placeholder="Hasta">
                </div>
            </div>
            
            <div class="modal-actions">
                <button class="btn btn-primary" onclick="applyFilters()">Aplicar Filtros</button>
                <button class="btn btn-secondary" onclick="closeFilters()">Cancelar</button>
            </div>
        </div>
    </div>

    <script src="js/simple.js"></script>
    <script>
        // Script inline para asegurar que los dropdowns funcionen
        document.addEventListener('DOMContentLoaded', function() {
            console.log('BibliosMax cargado correctamente');
            
            // Cerrar dropdowns al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.nav-icon') && !e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
                }
            });
        });
        
        // Función para toggle de dropdowns (backup)
        if (typeof toggleDropdown !== 'function') {
            window.toggleDropdown = function(dropdownId) {
                const dropdown = document.getElementById(dropdownId);
                if (!dropdown) {
                    console.error('Dropdown no encontrado:', dropdownId);
                    return;
                }
                
                // Cerrar otros dropdowns
                document.querySelectorAll('.dropdown').forEach(d => {
                    if (d.id !== dropdownId) {
                        d.classList.remove('active');
                    }
                });
                
                // Toggle el dropdown actual
                dropdown.classList.toggle('active');
                console.log('Dropdown toggled:', dropdownId, dropdown.classList.contains('active'));
            };
        }
        
        // Función para cambiar tema (backup)
        if (typeof toggleTheme !== 'function') {
            window.toggleTheme = function() {
                const currentTheme = document.documentElement.getAttribute('data-theme') || 'claro';
                const newTheme = currentTheme === 'claro' ? 'oscuro' : 'claro';
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                const icon = document.getElementById('theme-icon');
                if (icon) {
                    icon.textContent = newTheme === 'claro' ? '🌙' : '☀️';
                }
                console.log('Tema cambiado a:', newTheme);
            };
        }
        
        // Función para cambiar idioma (backup)
        if (typeof changeLanguage !== 'function') {
            window.changeLanguage = function(lang) {
                localStorage.setItem('language', lang);
                console.log('Idioma cambiado a:', lang);
                
                // Cerrar dropdown
                document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
                
                // Mostrar notificación
                alert('Idioma cambiado a: ' + lang + '\n(La traducción completa se implementará próximamente)');
            };
        }
        
        // Función para logout (backup)
        if (typeof logout !== 'function') {
            window.logout = async function() {
                if (confirm('¿Deseas cerrar tu sesión?')) {
                    try {
                        const response = await fetch('php/logout.php', { method: 'POST' });
                        if (response.ok) {
                            window.location.href = 'index.php';
                        }
                    } catch (error) {
                        console.error('Error al cerrar sesión:', error);
                        window.location.href = 'php/logout.php';
                    }
                }
            };
        }
    </script>
</body>
</html>
