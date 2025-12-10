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

// Listar productos
if ($method === 'GET' && $action === 'list') {
    $estado = $_GET['estado'] ?? 'todos';
    
    $query = "SELECT p.*, c.nombre as categoria_nombre 
              FROM productos p 
              LEFT JOIN categorias_productos c ON p.id_categoria = c.id_categoria";
    
    if ($estado !== 'todos') {
        $query .= " WHERE p.estado = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $estado);
    } else {
        $stmt = $conn->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $productos = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    echo json_encode(['success' => true, 'productos' => $productos]);
    $conn->close();
    exit;
}

// Obtener un producto por ID
if ($method === 'GET' && $action === 'get') {
    $id = intval($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        $conn->close();
        exit;
    }
    
    $stmt = $conn->prepare("SELECT p.*, c.nombre as categoria_nombre 
                           FROM productos p 
                           LEFT JOIN categorias_productos c ON p.id_categoria = c.id_categoria
                           WHERE p.id_producto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $producto = $result->fetch_assoc();
    $stmt->close();
    
    if ($producto) {
        echo json_encode(['success' => true, 'producto' => $producto]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
    }
    $conn->close();
    exit;
}

// Crear producto
if ($method === 'POST' && $action === 'create') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $stock_minimo = intval($_POST['stock_minimo'] ?? 5);
    $id_categoria = intval($_POST['id_categoria'] ?? 0);
    $imagen = trim($_POST['imagen'] ?? '');
    $estado = trim($_POST['estado'] ?? 'activo');
    
    // Validación
    if (empty($nombre) || $precio <= 0 || $stock < 0 || $id_categoria <= 0) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Verificar que la categoría existe
    $stmt = $conn->prepare("SELECT id_categoria FROM categorias_productos WHERE id_categoria = ?");
    $stmt->bind_param("i", $id_categoria);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Categoría no válida']);
        $conn->close();
        exit;
    }
    $stmt->close();
    
    // Insertar producto
    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, stock_minimo, id_categoria, imagen, estado, fecha_creacion) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssdiiiss", $nombre, $descripcion, $precio, $stock, $stock_minimo, $id_categoria, $imagen, $estado);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Producto creado exitosamente', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al crear el producto: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Actualizar producto
if ($method === 'POST' && $action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $stock_minimo = intval($_POST['stock_minimo'] ?? 5);
    $id_categoria = intval($_POST['id_categoria'] ?? 0);
    $imagen = trim($_POST['imagen'] ?? '');
    $estado = trim($_POST['estado'] ?? 'activo');
    
    // Validación
    if ($id <= 0 || empty($nombre) || $precio <= 0 || $stock < 0 || $id_categoria <= 0) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        $conn->close();
        exit;
    }
    
    // Verificar que la categoría existe
    $stmt = $conn->prepare("SELECT id_categoria FROM categorias_productos WHERE id_categoria = ?");
    $stmt->bind_param("i", $id_categoria);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Categoría no válida']);
        $conn->close();
        exit;
    }
    $stmt->close();
    
    // Actualizar producto
    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, stock_minimo = ?, 
                           id_categoria = ?, imagen = ?, estado = ?, fecha_actualizacion = NOW() 
                           WHERE id_producto = ?");
    $stmt->bind_param("ssdiiissi", $nombre, $descripcion, $precio, $stock, $stock_minimo, $id_categoria, $imagen, $estado, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Producto actualizado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el producto: ' . $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Cambiar estado del producto (activar/desactivar)
if ($method === 'POST' && $action === 'toggle') {
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID inválido']);
        $conn->close();
        exit;
    }
    
    // Obtener estado actual
    $stmt = $conn->prepare("SELECT estado FROM productos WHERE id_producto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $producto = $result->fetch_assoc();
    $stmt->close();
    
    if (!$producto) {
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        $conn->close();
        exit;
    }
    
    // Cambiar estado
    $nuevo_estado = $producto['estado'] === 'activo' ? 'inactivo' : 'activo';
    $stmt = $conn->prepare("UPDATE productos SET estado = ?, fecha_actualizacion = NOW() WHERE id_producto = ?");
    $stmt->bind_param("si", $nuevo_estado, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => "Producto $nuevo_estado correctamente"]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el estado']);
    }
    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
$conn->close();
?>

