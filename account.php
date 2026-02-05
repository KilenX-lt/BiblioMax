<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

iniciar_sesion();

// Verificar que el usuario esté logueado
if (!esta_logueado()) {
    redireccionar('auth.php');
}

$usuario = obtener_usuario_actual();
$mensaje = '';
$error = '';

// Procesar actualización de datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    try {
        $db = Database::getInstance()->getConnection();
        
        if ($accion === 'actualizar_perfil') {
            $nombre = limpiar_entrada($_POST['nombre']);
            $apellido = limpiar_entrada($_POST['apellido']);
            $correo = limpiar_entrada($_POST['correo']);
            
            if (empty($nombre) || empty($apellido) || empty($correo)) {
                $error = 'Todos los campos son obligatorios';
            } else if (!validar_email($correo)) {
                $error = 'El correo electrónico no es válido';
            } else {
                $stmt = $db->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, correo = ? WHERE id = ?");
                $stmt->execute([$nombre, $apellido, $correo, $usuario['id']]);
                $mensaje = 'Perfil actualizado correctamente';
                $usuario = obtener_usuario_actual(); // Recargar datos
            }
        }
        
        else if ($accion === 'cambiar_contrasena') {
            $password_actual = $_POST['password_actual'];
            $password_nueva = $_POST['password_nueva'];
            $password_confirmar = $_POST['password_confirmar'];
            
            if (!verificar_contrasena($password_actual, $usuario['contrasena'])) {
                $error = 'La contraseña actual es incorrecta';
            } else if (strlen($password_nueva) < 6) {
                $error = 'La nueva contraseña debe tener al menos 6 caracteres';
            } else if ($password_nueva !== $password_confirmar) {
                $error = 'Las contraseñas nuevas no coinciden';
            } else {
                $hash = hash_contrasena($password_nueva);
                $stmt = $db->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
                $stmt->execute([$hash, $usuario['id']]);
                $mensaje = 'Contraseña actualizada correctamente';
            }
        }
        
        else if ($accion === 'cambiar_tema') {
            $tema = $_POST['tema'];
            if (in_array($tema, ['claro', 'oscuro'])) {
                $stmt = $db->prepare("UPDATE usuarios SET tema = ? WHERE id = ?");
                $stmt->execute([$tema, $usuario['id']]);
                $mensaje = 'Tema actualizado correctamente';
                $usuario = obtener_usuario_actual();
            }
        }
        
        else if ($accion === 'cambiar_idioma') {
            $idioma = $_POST['idioma'];
            if (in_array($idioma, ['es', 'en', 'fr', 'de'])) {
                $stmt = $db->prepare("UPDATE usuarios SET idioma = ? WHERE id = ?");
                $stmt->execute([$idioma, $usuario['id']]);
                $mensaje = 'Idioma actualizado correctamente';
                $usuario = obtener_usuario_actual();
            }
        }
        
    } catch (PDOException $e) {
        error_log("Error en cuenta: " . $e->getMessage());
        $error = 'Error al actualizar. Intenta nuevamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - BibliosMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <link rel="stylesheet" href="css/auth.css">
    <style>
        .account-container {
            padding: 8rem 2rem 4rem;
            min-height: 100vh;
        }
        
        .account-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .account-header h1 {
            font-family: var(--font-display);
            font-size: 3rem;
            color: var(--primary-color);
        }
        
        .account-grid {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .account-sidebar {
            background: var(--bg-secondary);
            border-radius: 15px;
            padding: 1.5rem;
            height: fit-content;
            box-shadow: 0 5px 15px var(--shadow);
        }
        
        .sidebar-item {
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all var(--transition-normal);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .sidebar-item:hover {
            background: var(--bg-primary);
        }
        
        .sidebar-item.active {
            background: var(--secondary-color);
            color: white;
        }
        
        .account-content {
            background: var(--bg-secondary);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px var(--shadow);
        }
        
        .section {
            display: none;
        }
        
        .section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .section h2 {
            font-family: var(--font-display);
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
        }
        
        .user-avatar-large {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            font-weight: 700;
            color: white;
            margin: 0 auto 2rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .info-card {
            background: var(--bg-primary);
            padding: 1.5rem;
            border-radius: 10px;
        }
        
        .info-label {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }
        
        .info-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .theme-selector, .language-selector {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .theme-option, .lang-option {
            flex: 1;
            padding: 1rem;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all var(--transition-normal);
        }
        
        .theme-option:hover, .lang-option:hover {
            border-color: var(--secondary-color);
        }
        
        .theme-option.active, .lang-option.active {
            border-color: var(--secondary-color);
            background: var(--secondary-color);
            color: white;
        }
        
        .danger-zone {
            background: #ffe5e5;
            border: 2px solid #e74c3c;
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .danger-zone h3 {
            color: #c0392b;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .account-grid {
                grid-template-columns: 1fr;
            }
            
            .account-sidebar {
                display: flex;
                overflow-x: auto;
                padding: 1rem;
            }
            
            .sidebar-item {
                white-space: nowrap;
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

    <div class="account-container">
        <div class="container">
            <?php if ($mensaje): ?>
                <div class="success-message show"><?php echo $mensaje; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-message show"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="account-header">
                <h1>Mi Cuenta</h1>
            </div>
            
            <div class="account-grid">
                <div class="account-sidebar">
                    <div class="sidebar-item active" onclick="showSection('perfil')">
                        👤 Perfil
                    </div>
                    <div class="sidebar-item" onclick="showSection('seguridad')">
                        🔒 Seguridad
                    </div>
                    <div class="sidebar-item" onclick="showSection('preferencias')">
                        ⚙️ Preferencias
                    </div>
                </div>
                
                <div class="account-content">
                    <!-- Sección Perfil -->
                    <div id="perfil" class="section active">
                        <h2>Información del Perfil</h2>
                        
                        <div class="user-avatar-large">
                            <?php echo mb_substr($usuario['nombre'], 0, 1); ?>
                        </div>
                        
                        <form method="POST">
                            <input type="hidden" name="accion" value="actualizar_perfil">
                            
                            <div class="form-group">
                                <label>Usuario</label>
                                <input type="text" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" disabled>
                                <small style="color: var(--text-secondary);">El nombre de usuario no se puede cambiar</small>
                            </div>
                            
                            <div class="form-group">
                                <label>Nombre</label>
                                <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Apellido</label>
                                <input type="text" name="apellido" value="<?php echo htmlspecialchars($usuario['apellido']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Correo Electrónico</label>
                                <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                            </div>
                            
                            <div class="info-grid">
                                <div class="info-card">
                                    <div class="info-label">Edad</div>
                                    <div class="info-value"><?php echo $usuario['edad']; ?> años</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Miembro desde</div>
                                    <div class="info-value"><?php echo formatear_fecha($usuario['fecha_registro'], 'd/m/Y'); ?></div>
                                </div>
                            </div>
                            
                            <button type="submit" class="submit-btn">Guardar Cambios</button>
                        </form>
                    </div>
                    
                    <!-- Sección Seguridad -->
                    <div id="seguridad" class="section">
                        <h2>Seguridad</h2>
                        
                        <form method="POST">
                            <input type="hidden" name="accion" value="cambiar_contrasena">
                            
                            <div class="form-group password-toggle">
                                <label>Contraseña Actual</label>
                                <input type="password" name="password_actual" id="pass-actual" required>
                            </div>
                            
                            <div class="form-group password-toggle">
                                <label>Nueva Contraseña</label>
                                <input type="password" name="password_nueva" id="pass-nueva" minlength="6" required>
                            </div>
                            
                            <div class="form-group password-toggle">
                                <label>Confirmar Nueva Contraseña</label>
                                <input type="password" name="password_confirmar" id="pass-confirmar" minlength="6" required>
                            </div>
                            
                            <button type="submit" class="submit-btn">Cambiar Contraseña</button>
                        </form>
                        
                        <div class="danger-zone">
                            <h3>⚠️ Zona de Peligro</h3>
                            <p>Eliminar tu cuenta es permanente y no se puede deshacer.</p>
                            <button class="btn btn-secondary" onclick="confirmarEliminar()" style="margin-top: 1rem;">
                                Eliminar Cuenta
                            </button>
                        </div>
                    </div>
                    
                    <!-- Sección Preferencias -->
                    <div id="preferencias" class="section">
                        <h2>Preferencias</h2>
                        
                        <h3 style="margin-bottom: 1rem;">Tema</h3>
                        <form method="POST">
                            <input type="hidden" name="accion" value="cambiar_tema">
                            <div class="theme-selector">
                                <div class="theme-option <?php echo $usuario['tema'] === 'claro' ? 'active' : ''; ?>" 
                                     onclick="document.querySelector('input[name=tema][value=claro]').checked = true; this.closest('form').submit();">
                                    ☀️ Claro
                                    <input type="radio" name="tema" value="claro" <?php echo $usuario['tema'] === 'claro' ? 'checked' : ''; ?> style="display:none;">
                                </div>
                                <div class="theme-option <?php echo $usuario['tema'] === 'oscuro' ? 'active' : ''; ?>"
                                     onclick="document.querySelector('input[name=tema][value=oscuro]').checked = true; this.closest('form').submit();">
                                    🌙 Oscuro
                                    <input type="radio" name="tema" value="oscuro" <?php echo $usuario['tema'] === 'oscuro' ? 'checked' : ''; ?> style="display:none;">
                                </div>
                            </div>
                        </form>
                        
                        <h3 style="margin: 2rem 0 1rem;">Idioma</h3>
                        <form method="POST">
                            <input type="hidden" name="accion" value="cambiar_idioma">
                            <div class="language-selector">
                                <div class="lang-option <?php echo $usuario['idioma'] === 'es' ? 'active' : ''; ?>"
                                     onclick="document.querySelector('input[name=idioma][value=es]').checked = true; this.closest('form').submit();">
                                    🇪🇸 Español
                                    <input type="radio" name="idioma" value="es" <?php echo $usuario['idioma'] === 'es' ? 'checked' : ''; ?> style="display:none;">
                                </div>
                                <div class="lang-option <?php echo $usuario['idioma'] === 'en' ? 'active' : ''; ?>"
                                     onclick="document.querySelector('input[name=idioma][value=en]').checked = true; this.closest('form').submit();">
                                    🇬🇧 English
                                    <input type="radio" name="idioma" value="en" <?php echo $usuario['idioma'] === 'en' ? 'checked' : ''; ?> style="display:none;">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/simple.js"></script>
    <script>
        function showSection(sectionId) {
            // Ocultar todas las secciones
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.sidebar-item').forEach(s => s.classList.remove('active'));
            
            // Mostrar la sección seleccionada
            document.getElementById(sectionId).classList.add('active');
            event.target.classList.add('active');
        }
        
        function confirmarEliminar() {
            if (confirm('¿Estás SEGURO de que quieres eliminar tu cuenta? Esta acción NO se puede deshacer.')) {
                if (confirm('Esta es tu última oportunidad. ¿Confirmas que deseas eliminar tu cuenta permanentemente?')) {
                    alert('Funcionalidad de eliminación de cuenta próximamente');
                }
            }
        }
    </script>
</body>
</html>
