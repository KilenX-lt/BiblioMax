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
$nombre = limpiar_entrada($data['name'] ?? '');
$apellido = limpiar_entrada($data['lastname'] ?? '');
$correo = limpiar_entrada($data['email'] ?? '');
$edad = intval($data['age'] ?? 0);
$password = $data['password'] ?? '';

// Validar campos obligatorios
if (empty($username) || empty($nombre) || empty($apellido) || empty($correo) || empty($password) || $edad <= 0) {
    json_response(['success' => false, 'message' => 'Por favor completa todos los campos obligatorios']);
}

// Validar nombre de usuario (solo letras, números y guiones bajos)
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
    json_response(['success' => false, 'message' => 'El nombre de usuario debe tener entre 3 y 50 caracteres alfanuméricos']);
}

// Validar correo
if (!validar_email($correo)) {
    json_response(['success' => false, 'message' => 'El correo electrónico no es válido']);
}

// Validar edad
if ($edad < 10 || $edad > 120) {
    json_response(['success' => false, 'message' => 'Por favor ingresa una edad válida']);
}

// Validar contraseña
if (strlen($password) < 6) {
    json_response(['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres']);
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Verificar si el usuario ya existe
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE usuario = ? OR correo = ?");
    $stmt->execute([$username, $correo]);
    
    if ($stmt->fetch()) {
        json_response(['success' => false, 'message' => 'El usuario o correo ya está registrado']);
    }
    
    // Hash de la contraseña
    $password_hash = hash_contrasena($password);
    
    // Insertar nuevo usuario
    $stmt = $db->prepare("
        INSERT INTO usuarios (usuario, nombre, apellido, correo, contrasena, edad)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $username,
        $nombre,
        $apellido,
        $correo,
        $password_hash,
        $edad
    ]);
    
    $usuario_id = $db->lastInsertId();
    
    // Iniciar sesión automáticamente
    iniciar_sesion();
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['usuario_nombre'] = $username;
    
    json_response([
        'success' => true,
        'message' => 'Cuenta creada exitosamente',
        'user' => [
            'id' => $usuario_id,
            'usuario' => $username,
            'nombre' => $nombre,
            'correo' => $correo,
            'edad' => $edad,
            'es_mayor' => es_mayor_edad($edad)
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Error en registro: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Error del servidor. Intenta nuevamente.'], 500);
}
?>
