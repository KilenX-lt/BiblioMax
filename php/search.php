<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Verificar que sea una petición GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['success' => false, 'message' => 'Método no permitido'], 405);
}

$query = limpiar_entrada($_GET['q'] ?? '');

if (strlen($query) < 2) {
    json_response(['success' => false, 'message' => 'La búsqueda debe tener al menos 2 caracteres']);
}

iniciar_sesion();
$usuario = obtener_usuario_actual();

try {
    $db = Database::getInstance()->getConnection();
    
    // Buscar libros usando LIKE para búsqueda parcial
    $search_term = '%' . $query . '%';
    
    // Si el usuario no está logueado o es menor de edad, excluir contenido para adultos
    $edad_restriction = '';
    $params = [$search_term, $search_term, $search_term];
    
    if (!$usuario || !es_mayor_edad($usuario['edad'])) {
        $edad_restriction = ' AND mayores_edad = 0';
    }
    
    $sql = "
        SELECT 
            id,
            titulo,
            autor,
            genero,
            descripcion,
            portada,
            precio,
            es_gratis,
            mayores_edad
        FROM libros
        WHERE (
            titulo LIKE ? OR 
            autor LIKE ? OR 
            genero LIKE ?
        )
        {$edad_restriction}
        ORDER BY 
            CASE 
                WHEN titulo LIKE ? THEN 1
                WHEN autor LIKE ? THEN 2
                ELSE 3
            END,
            titulo ASC
        LIMIT 10
    ";
    
    $params = array_merge($params, [$query . '%', $query . '%']);
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $resultados = $stmt->fetchAll();
    
    // Formatear resultados
    $libros = array_map(function($libro) {
        return [
            'id' => $libro['id'],
            'titulo' => $libro['titulo'],
            'autor' => $libro['autor'],
            'genero' => $libro['genero'],
            'descripcion' => mb_substr($libro['descripcion'], 0, 150) . '...',
            'portada' => $libro['portada'],
            'precio' => floatval($libro['precio']),
            'es_gratis' => (bool)$libro['es_gratis'],
            'mayores_edad' => (bool)$libro['mayores_edad']
        ];
    }, $resultados);
    
    json_response([
        'success' => true,
        'results' => $libros,
        'count' => count($libros)
    ]);
    
} catch (PDOException $e) {
    error_log("Error en búsqueda: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Error en la búsqueda'], 500);
}
?>
