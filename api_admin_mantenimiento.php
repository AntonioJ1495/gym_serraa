<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || !isAdminUser()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$conn = getConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Verificar si la tabla existe, si no, crearla
$checkTable = $conn->query("SHOW TABLES LIKE 'mantenimiento'");
if (!$checkTable || $checkTable->num_rows === 0) {
    $createTable = "CREATE TABLE IF NOT EXISTS `mantenimiento` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `area` varchar(100) NOT NULL,
        `tipo` varchar(50) NOT NULL,
        `descripcion` text NOT NULL,
        `fecha_programada` date NOT NULL,
        `fecha_completado` date DEFAULT NULL,
        `estado` varchar(20) NOT NULL DEFAULT 'pendiente',
        `notas` text DEFAULT NULL,
        `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `fecha_actualizacion` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $conn->query($createTable);
}

// Listar mantenimientos
if ($method === 'GET' && $action === 'list') {
    $estado = $_GET['estado'] ?? 'todos';
    
    $query = "SELECT * FROM mantenimiento";
    
    if ($estado !== 'todos') {
        $query .= " WHERE estado = ?";
        $query .= " ORDER BY fecha_programada DESC, fecha_registro DESC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $estado);
    } else {
        $query .= " ORDER BY fecha_programada DESC, fecha_registro DESC";
        $stmt = $conn->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $mantenimientos = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    echo json_encode(['success' => true, 'mantenimientos' => $mantenimientos]);
    $conn->close();
    exit;
}

// Obtener un mantenimiento por ID
if ($method === 'GET' && $action === 'get') {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        $conn->close();
        exit;
    }
    
    $stmt = $conn->prepare("SELECT * FROM mantenimiento WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $mantenimiento = $result->fetch_assoc();
    $stmt->close();
    
    if ($mantenimiento) {
        echo json_encode(['success' => true, 'mantenimiento' => $mantenimiento]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Mantenimiento no encontrado']);
    }
    $conn->close();
    exit;
}

// Crear mantenimiento
if ($method === 'POST' && $action === 'create') {
    $area = trim($_POST['area'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_programada = trim($_POST['fecha_programada'] ?? '');
    $estado = trim($_POST['estado'] ?? 'pendiente');
    
    // Validación
    if (empty($area) || empty($tipo) || empty($descripcion) || empty($fecha_programada)) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Insertar mantenimiento
    $stmt = $conn->prepare("INSERT INTO mantenimiento (area, tipo, descripcion, fecha_programada, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $area, $tipo, $descripcion, $fecha_programada, $estado);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Mantenimiento registrado exitosamente', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al registrar el mantenimiento: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Actualizar mantenimiento
if ($method === 'POST' && $action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $area = trim($_POST['area'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $fecha_programada = trim($_POST['fecha_programada'] ?? '');
    $estado = trim($_POST['estado'] ?? 'pendiente');
    
    // Validación
    if ($id <= 0 || empty($area) || empty($tipo) || empty($descripcion) || empty($fecha_programada)) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Si el estado cambia a completado, actualizar fecha_completado
    $fecha_completado = null;
    if ($estado === 'completado') {
        $fecha_completado = date('Y-m-d');
    }
    
    // Actualizar mantenimiento
    if ($fecha_completado) {
        $stmt = $conn->prepare("UPDATE mantenimiento SET area = ?, tipo = ?, descripcion = ?, fecha_programada = ?, estado = ?, fecha_completado = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $area, $tipo, $descripcion, $fecha_programada, $estado, $fecha_completado, $id);
    } else {
        $stmt = $conn->prepare("UPDATE mantenimiento SET area = ?, tipo = ?, descripcion = ?, fecha_programada = ?, estado = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $area, $tipo, $descripcion, $fecha_programada, $estado, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Mantenimiento actualizado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el mantenimiento: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
$conn->close();
?>

