<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || !isAdminUser()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$conn = getConnection();
$type = $_GET['type'] ?? 'summary';

// Verificar que las tablas existan
$checkVentas = $conn->query("SHOW TABLES LIKE 'ventas'");
$checkDetalle = $conn->query("SHOW TABLES LIKE 'detalle_ventas'");

if (!$checkVentas || $checkVentas->num_rows === 0 || !$checkDetalle || $checkDetalle->num_rows === 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Las tablas de ventas no existen',
        'data' => []
    ]);
    $conn->close();
    exit;
}

switch ($type) {
    case 'sales_by_period':
        // Ventas por mes (últimos 12 meses)
        $query = "SELECT DATE_FORMAT(fecha_venta, '%Y-%m') as period, 
                         COALESCE(SUM(total), 0) as total 
                  FROM ventas 
                  WHERE estado = 'completada'
                  GROUP BY period 
                  ORDER BY period DESC 
                  LIMIT 12";
        $result = $conn->query($query);
        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al obtener datos', 'data' => []]);
        }
        break;
        
    case 'top_products':
        // Productos más vendidos (top 5)
        $query = "SELECT p.nombre as name, SUM(dv.cantidad) as sold 
                  FROM detalle_ventas dv
                  INNER JOIN productos p ON dv.id_producto = p.id_producto
                  INNER JOIN ventas v ON dv.id_venta = v.id_venta
                  WHERE v.estado = 'completada'
                  GROUP BY dv.id_producto, p.nombre
                  ORDER BY sold DESC 
                  LIMIT 5";
        $result = $conn->query($query);
        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al obtener datos', 'data' => []]);
        }
        break;
        
    case 'revenue_by_category':
        // Ingresos por categoría
        $query = "SELECT c.nombre as category, COALESCE(SUM(dv.subtotal), 0) as revenue 
                  FROM detalle_ventas dv
                  INNER JOIN productos p ON dv.id_producto = p.id_producto
                  INNER JOIN categorias_productos c ON p.id_categoria = c.id_categoria
                  INNER JOIN ventas v ON dv.id_venta = v.id_venta
                  WHERE v.estado = 'completada'
                  GROUP BY c.id_categoria, c.nombre
                  ORDER BY revenue DESC";
        $result = $conn->query($query);
        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al obtener datos', 'data' => []]);
        }
        break;
        
    default:
        // Resumen general
        $query = "SELECT 
                    COUNT(*) as total_sales, 
                    COALESCE(SUM(total), 0) as total_revenue,
                    COUNT(DISTINCT id_usuario) as total_customers
                  FROM ventas 
                  WHERE estado = 'completada'";
        $result = $conn->query($query);
        if ($result) {
            $data = $result->fetch_assoc();
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al obtener datos', 'data' => []]);
        }
        break;
}

$conn->close();
?>

