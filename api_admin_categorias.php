<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || !isAdminUser()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$conn = getConnection();

// Obtener todas las categorías
$result = $conn->query("SELECT * FROM categorias_productos ORDER BY nombre");
if ($result) {
    $categorias = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['success' => true, 'categorias' => $categorias]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al cargar categorías']);
}

$conn->close();
?>

