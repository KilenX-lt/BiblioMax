<?php
require_once __DIR__ . '/config.php';

// Iniciar sesión si no está iniciada
function iniciar_sesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Verificar si el usuario está logueado
function esta_logueado() {
    iniciar_sesion();
    return isset($_SESSION['usuario_id']);
}

// Obtener información del usuario actual
function obtener_usuario_actual() {
    if (!esta_logueado()) {
        return null;
    }
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    return $stmt->fetch();
}

// Sanitizar entrada
function limpiar_entrada($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validar email
function validar_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validar edad
function es_mayor_edad($edad) {
    return $edad >= 18;
}

// Hash de contraseña
function hash_contrasena($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verificar contraseña
function verificar_contrasena($password, $hash) {
    return password_verify($password, $hash);
}

// Generar token seguro
function generar_token() {
    return bin2hex(random_bytes(32));
}

// Redireccionar
function redireccionar($url) {
    header("Location: " . $url);
    exit();
}

// Respuesta JSON
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

// Verificar acceso a libro según edad
function puede_acceder_libro($libro, $usuario = null) {
    if (!$libro['mayores_edad']) {
        return true;
    }
    
    if (!$usuario) {
        return false;
    }
    
    return es_mayor_edad($usuario['edad']);
}

// Formatear precio
function formatear_precio($precio) {
    return '$' . number_format($precio, 2, '.', ',');
}

// Obtener nombre de mes en español
function mes_espanol($mes) {
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
    return $meses[$mes] ?? '';
}

// Formatear fecha
function formatear_fecha($fecha, $formato = 'd/m/Y') {
    if (empty($fecha)) return '';
    $timestamp = strtotime($fecha);
    return date($formato, $timestamp);
}

// Traducir textos según idioma
function traducir($key, $idioma = 'es') {
    $traducciones = [
        'es' => [
            'welcome' => 'Bienvenido a BibliosMax',
            'search' => 'Buscar libros...',
            'login' => 'Iniciar Sesión',
            'register' => 'Registrarse',
            'logout' => 'Cerrar Sesión',
            'my_library' => 'Mi Biblioteca',
            'account' => 'Cuenta',
            'free' => 'Gratis',
            'adults_only' => 'Solo Mayores de Edad'
        ],
        'en' => [
            'welcome' => 'Welcome to BibliosMax',
            'search' => 'Search books...',
            'login' => 'Login',
            'register' => 'Sign Up',
            'logout' => 'Logout',
            'my_library' => 'My Library',
            'account' => 'Account',
            'free' => 'Free',
            'adults_only' => 'Adults Only'
        ]
    ];
    
    return $traducciones[$idioma][$key] ?? $key;
}

// Proteger contra CSRF
function generar_csrf_token() {
    iniciar_sesion();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validar_csrf_token($token) {
    iniciar_sesion();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
