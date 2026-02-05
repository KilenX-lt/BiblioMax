<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Método no permitido'], 405);
}

// Verificar que el usuario esté logueado
iniciar_sesion();
if (!esta_logueado()) {
    json_response(['success' => false, 'message' => 'Debes iniciar sesión'], 401);
}

// Obtener datos JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    json_response(['success' => false, 'message' => 'Datos inválidos']);
}

try {
    $db = Database::getInstance()->getConnection();
    $usuario_id = $_SESSION['usuario_id'];
    
    // Campos permitidos para actualizar
    $allowed_fields = ['tema', 'idioma'];
    $updates = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        if (in_array($key, $allowed_fields)) {
            $updates[] = "$key = ?";
            $params[] = limpiar_entrada($value);
        }
    }
    
    if (empty($updates)) {
        json_response(['success' => false, 'message' => 'No hay datos para actualizar']);
    }
    
    $params[] = $usuario_id;
    
    $sql = "UPDATE usuarios SET " . implode(', ', $updates) . " WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    
    json_response([
        'success' => true,
        'message' => 'Preferencias actualizadas correctamente'
    ]);
    
} catch (PDOException $e) {
    error_log("Error al actualizar preferencias: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Error del servidor'], 500);
}
?>
