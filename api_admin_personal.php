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
$checkTable = $conn->query("SHOW TABLES LIKE 'personal'");
if (!$checkTable || $checkTable->num_rows === 0) {
    $createTable = "CREATE TABLE IF NOT EXISTS `personal` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nombre` varchar(100) NOT NULL,
        `apellido` varchar(100) NOT NULL,
        `cargo` varchar(50) NOT NULL,
        `telefono` varchar(20) NOT NULL,
        `email` varchar(100) DEFAULT NULL,
        `estado` varchar(20) NOT NULL DEFAULT 'activo',
        `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `fecha_actualizacion` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $conn->query($createTable);
}

// Listar personal
if ($method === 'GET' && $action === 'list') {
    $search = trim($_GET['search'] ?? '');
    
    $query = "SELECT * FROM personal WHERE 1=1";
    
    if (!empty($search)) {
        $query .= " AND (nombre LIKE ? OR apellido LIKE ? OR cargo LIKE ?)";
        $searchParam = "%$search%";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
    } else {
        $stmt = $conn->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $personal = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    echo json_encode(['success' => true, 'personal' => $personal]);
    $conn->close();
    exit;
}

// Obtener un personal por ID
if ($method === 'GET' && $action === 'get') {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        $conn->close();
        exit;
    }
    
    $stmt = $conn->prepare("SELECT * FROM personal WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $personal = $result->fetch_assoc();
    $stmt->close();
    
    if ($personal) {
        echo json_encode(['success' => true, 'personal' => $personal]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Personal no encontrado']);
    }
    $conn->close();
    exit;
}

// Crear personal
if ($method === 'POST' && $action === 'create') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $estado = trim($_POST['estado'] ?? 'activo');
    
    // Validación
    if (empty($nombre) || empty($apellido) || empty($cargo) || empty($telefono)) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Insertar personal
    $stmt = $conn->prepare("INSERT INTO personal (nombre, apellido, cargo, telefono, email, estado) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nombre, $apellido, $cargo, $telefono, $email, $estado);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Personal creado exitosamente', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al crear el personal: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Actualizar personal
if ($method === 'POST' && $action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $cargo = trim($_POST['cargo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $estado = trim($_POST['estado'] ?? 'activo');
    
    // Validación
    if ($id <= 0 || empty($nombre) || empty($apellido) || empty($cargo) || empty($telefono)) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Actualizar personal
    $stmt = $conn->prepare("UPDATE personal SET nombre = ?, apellido = ?, cargo = ?, telefono = ?, email = ?, estado = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $nombre, $apellido, $cargo, $telefono, $email, $estado, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Personal actualizado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el personal: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
$conn->close();
?>

