<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$conn = getConnection();
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? $_POST['action'] ?? $_GET['action'] ?? '';

if ($method === 'POST' && $action === 'crear_venta') {
    $id_usuario = $_SESSION['user_id'];
    $id_vendedor = $_SESSION['user_id']; // El mismo usuario que compra, o se puede cambiar si es admin
    $items = $input['items'] ?? [];
    $metodo_pago = $input['metodo_pago'] ?? 'efectivo';
    $notas = $input['notas'] ?? '';
    
    if (empty($items)) {
        echo json_encode(['success' => false, 'message' => 'El carrito está vacío']);
        $conn->close();
        exit;
    }
    
    // Calcular total
    $total = 0;
    foreach ($items as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    
    // Verificar que las tablas existan
    $checkVentas = $conn->query("SHOW TABLES LIKE 'ventas'");
    $checkDetalle = $conn->query("SHOW TABLES LIKE 'detalle_ventas'");
    
    if (!$checkVentas || $checkVentas->num_rows === 0 || !$checkDetalle || $checkDetalle->num_rows === 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Las tablas de ventas no existen. Por favor ejecuta el script crear_tablas_ventas.php o crear_tablas_ventas.sql'
        ]);
        $conn->close();
        exit;
    }
    
    // Iniciar transacción
    $conn->begin_transaction();
    
    try {
        // Crear venta
        $stmt = $conn->prepare("INSERT INTO ventas (id_usuario, id_vendedor, total, metodo_pago, estado, notas) VALUES (?, ?, ?, ?, 'completada', ?)");
        $stmt->bind_param("iidss", $id_usuario, $id_vendedor, $total, $metodo_pago, $notas);
        $stmt->execute();
        $id_venta = $conn->insert_id;
        $stmt->close();
        
        // Crear detalles de venta y actualizar stock
        foreach ($items as $item) {
            $id_producto = (int)$item['id'];
            $cantidad = (int)$item['cantidad'];
            $precio_unitario = floatval($item['precio']);
            $subtotal = $precio_unitario * $cantidad;
            
            // Verificar stock disponible
            $stmt = $conn->prepare("SELECT stock FROM productos WHERE id_producto = ? AND estado = 'activo'");
            $stmt->bind_param("i", $id_producto);
            $stmt->execute();
            $result = $stmt->get_result();
            $producto = $result->fetch_assoc();
            $stmt->close();
            
            if (!$producto || $producto['stock'] < $cantidad) {
                throw new Exception("Stock insuficiente para el producto ID: $id_producto");
            }
            
            // Insertar detalle
            $stmt = $conn->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $id_venta, $id_producto, $cantidad, $precio_unitario, $subtotal);
            $stmt->execute();
            $stmt->close();
            
            // Actualizar stock
            $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
            $stmt->bind_param("ii", $cantidad, $id_producto);
            $stmt->execute();
            $stmt->close();
        }
        
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Venta realizada exitosamente', 'id_venta' => $id_venta]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
    $conn->close();
    exit;
}

if ($method === 'GET' && $action === 'listar') {
    // Usuarios solo ven sus propias ventas
    $id_usuario = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT v.*, u.nombre as usuario_nombre, u.apellido as usuario_apellido, 
                            v2.nombre as vendedor_nombre, v2.apellido as vendedor_apellido
                            FROM ventas v
                            LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
                            LEFT JOIN usuarios v2 ON v.id_vendedor = v2.id_usuario
                            WHERE v.id_usuario = ?
                            ORDER BY v.fecha_venta DESC");
    $stmt->bind_param("i", $id_usuario);
    
    $stmt->execute();
    $result = $stmt->get_result();
    $ventas = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Obtener detalles de cada venta
    foreach ($ventas as &$venta) {
        $stmt = $conn->prepare("SELECT d.*, p.nombre as producto_nombre 
                                FROM detalle_ventas d
                                INNER JOIN productos p ON d.id_producto = p.id_producto
                                WHERE d.id_venta = ?");
        $stmt->bind_param("i", $venta['id_venta']);
        $stmt->execute();
        $result = $stmt->get_result();
        $venta['detalles'] = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
    
    echo json_encode(['success' => true, 'ventas' => $ventas]);
    $conn->close();
    exit;
}

$conn->close();
?>

