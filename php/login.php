<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Método no permitido'], 405);
}

// Obtener datos JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    json_response(['success' => false, 'message' => 'Datos inválidos']);
}

$username = limpiar_entrada($data['username'] ?? '');
$password = $data['password'] ?? '';
$remember = isset($data['remember']) && $data['remember'];

// Validar campos
if (empty($username) || empty($password)) {
    json_response(['success' => false, 'message' => 'Por favor completa todos los campos']);
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Buscar usuario por nombre de usuario o correo
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = ? OR correo = ? LIMIT 1");
    $stmt->execute([$username, $username]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        json_response(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
    }
    
    // Verificar contraseña
    if (!verificar_contrasena($password, $usuario['contrasena'])) {
        json_response(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
    }
    
    // Iniciar sesión
    iniciar_sesion();
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['usuario'];
    
    // Actualizar último acceso
    $stmt = $db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
    $stmt->execute([$usuario['id']]);
    
    // Configurar cookie de recordar si es necesario
    if ($remember) {
        $token = generar_token();
        setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 días
        
        // Guardar token en la base de datos (opcional, para mayor seguridad)
        // Aquí podrías crear una tabla de tokens de sesión
    }
    
    json_response([
        'success' => true,
        'message' => 'Inicio de sesión exitoso',
        'user' => [
            'id' => $usuario['id'],
            'usuario' => $usuario['usuario'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo']
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Error en login: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Error del servidor. Intenta nuevamente.'], 500);
}
?>
