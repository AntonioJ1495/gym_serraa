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

// Listar usuarios
if ($method === 'GET' && $action === 'list') {
    $search = trim($_GET['search'] ?? '');
    
    $query = "SELECT id_usuario, nombre, apellido, correo, telefono, tipo_membresia, fecha_registro,
              CASE 
                  WHEN correo = ? THEN 'admin'
                  WHEN tipo_membresia = 'Admin' THEN 'admin'
                  ELSE 'usuario'
              END as rol
              FROM usuarios WHERE 1=1";
    
    if (!empty($search)) {
        $query .= " AND (nombre LIKE ? OR apellido LIKE ? OR correo LIKE ?)";
    }
    
    $query .= " ORDER BY fecha_registro DESC";
    
    $adminEmail = ADMIN_EMAIL;
    
    if (!empty($search)) {
        $searchParam = "%$search%";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $adminEmail, $searchParam, $searchParam, $searchParam);
    } else {
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $adminEmail);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $usuarios = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    echo json_encode(['success' => true, 'usuarios' => $usuarios]);
    $conn->close();
    exit;
}

// Obtener un usuario por ID
if ($method === 'GET' && $action === 'get') {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        $conn->close();
        exit;
    }
    
    $stmt = $conn->prepare("SELECT id_usuario, nombre, apellido, correo, telefono, tipo_membresia, fecha_registro 
                           FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    $stmt->close();
    
    if ($usuario) {
        echo json_encode(['success' => true, 'usuario' => $usuario]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    }
    $conn->close();
    exit;
}

// Actualizar usuario
if ($method === 'POST' && $action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $tipo_membresia = trim($_POST['tipo_membresia'] ?? '');
    
    // Validación básica
    if ($id <= 0 || empty($nombre) || empty($apellido) || empty($correo)) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Verificar que el correo no esté en uso por otro usuario
    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? AND id_usuario != ?");
    $stmt->bind_param("si", $correo, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'El correo ya está en uso']);
        $conn->close();
        exit;
    }
    $stmt->close();
    
    // Actualizar usuario
    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, telefono = ?, tipo_membresia = ? WHERE id_usuario = ?");
    $stmt->bind_param("sssssi", $nombre, $apellido, $correo, $telefono, $tipo_membresia, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Usuario actualizado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el usuario: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
$conn->close();
?>

