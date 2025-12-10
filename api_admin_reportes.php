<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || !isAdminUser()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$conn = getConnection();
$tipo = $_GET['tipo'] ?? 'general';

$reporte = [];

switch ($tipo) {
    case 'general':
        // Reporte general del gimnasio
        $reporte['fecha_generacion'] = date('Y-m-d H:i:s');
        
        // Estadísticas de usuarios
        $result = $conn->query("SELECT COUNT(*) as total FROM usuarios");
        $reporte['total_usuarios'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo_membresia = 'premium'");
        $reporte['usuarios_premium'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo_membresia = 'basica'");
        $reporte['usuarios_basica'] = $result->fetch_assoc()['total'];
        
        // Estadísticas de productos
        $result = $conn->query("SELECT COUNT(*) as total FROM productos");
        $reporte['total_productos'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT COUNT(*) as total FROM productos WHERE estado = 'activo'");
        $reporte['productos_activos'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT SUM(stock) as total FROM productos WHERE estado = 'activo'");
        $reporte['stock_total'] = $result->fetch_assoc()['total'] ?? 0;
        
        // Estadísticas de ventas
        $checkVentas = $conn->query("SHOW TABLES LIKE 'ventas'");
        if ($checkVentas && $checkVentas->num_rows > 0) {
            $result = $conn->query("SELECT COUNT(*) as total FROM ventas WHERE estado = 'completada'");
            $reporte['total_ventas'] = $result->fetch_assoc()['total'];
            
            $result = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM ventas WHERE estado = 'completada'");
            $reporte['ingresos_totales'] = number_format($result->fetch_assoc()['total'], 2);
            
            $result = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM ventas WHERE estado = 'completada' AND DATE(fecha_venta) = CURDATE()");
            $reporte['ingresos_hoy'] = number_format($result->fetch_assoc()['total'], 2);
        } else {
            $reporte['total_ventas'] = 0;
            $reporte['ingresos_totales'] = '0.00';
            $reporte['ingresos_hoy'] = '0.00';
        }
        
        // Estadísticas de personal
        $checkPersonal = $conn->query("SHOW TABLES LIKE 'personal'");
        if ($checkPersonal && $checkPersonal->num_rows > 0) {
            $result = $conn->query("SELECT COUNT(*) as total FROM personal WHERE estado = 'activo'");
            $reporte['personal_activo'] = $result->fetch_assoc()['total'];
        } else {
            $reporte['personal_activo'] = 0;
        }
        
        // Estadísticas de mantenimiento
        $checkMantenimiento = $conn->query("SHOW TABLES LIKE 'mantenimiento'");
        if ($checkMantenimiento && $checkMantenimiento->num_rows > 0) {
            $result = $conn->query("SELECT COUNT(*) as total FROM mantenimiento WHERE estado = 'pendiente'");
            $reporte['mantenimientos_pendientes'] = $result->fetch_assoc()['total'];
        } else {
            $reporte['mantenimientos_pendientes'] = 0;
        }
        
        break;
        
    case 'ventas':
        $reporte['fecha_generacion'] = date('Y-m-d H:i:s');
        
        $checkVentas = $conn->query("SHOW TABLES LIKE 'ventas'");
        if ($checkVentas && $checkVentas->num_rows > 0) {
            // Ventas del mes actual
            $result = $conn->query("SELECT COUNT(*) as total FROM ventas WHERE estado = 'completada' AND MONTH(fecha_venta) = MONTH(CURDATE()) AND YEAR(fecha_venta) = YEAR(CURDATE())");
            $reporte['ventas_mes_actual'] = $result->fetch_assoc()['total'];
            
            $result = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM ventas WHERE estado = 'completada' AND MONTH(fecha_venta) = MONTH(CURDATE()) AND YEAR(fecha_venta) = YEAR(CURDATE())");
            $reporte['ingresos_mes_actual'] = number_format($result->fetch_assoc()['total'], 2);
            
            // Top 5 productos más vendidos
            $result = $conn->query("SELECT p.nombre, SUM(dv.cantidad) as cantidad_vendida 
                                   FROM detalle_ventas dv
                                   INNER JOIN productos p ON dv.id_producto = p.id_producto
                                   INNER JOIN ventas v ON dv.id_venta = v.id_venta
                                   WHERE v.estado = 'completada'
                                   GROUP BY p.id_producto, p.nombre
                                   ORDER BY cantidad_vendida DESC
                                   LIMIT 5");
            $reporte['productos_mas_vendidos'] = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $reporte['ventas_mes_actual'] = 0;
            $reporte['ingresos_mes_actual'] = '0.00';
            $reporte['productos_mas_vendidos'] = [];
        }
        
        break;
        
    case 'usuarios':
        $reporte['fecha_generacion'] = date('Y-m-d H:i:s');
        
        $result = $conn->query("SELECT COUNT(*) as total FROM usuarios");
        $reporte['total_usuarios'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT tipo_membresia, COUNT(*) as cantidad FROM usuarios GROUP BY tipo_membresia");
        $reporte['usuarios_por_membresia'] = $result->fetch_all(MYSQLI_ASSOC);
        
        $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE DATE(fecha_registro) = CURDATE()");
        $reporte['nuevos_usuarios_hoy'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE MONTH(fecha_registro) = MONTH(CURDATE()) AND YEAR(fecha_registro) = YEAR(CURDATE())");
        $reporte['nuevos_usuarios_mes'] = $result->fetch_assoc()['total'];
        
        break;
        
    case 'inventario':
        $reporte['fecha_generacion'] = date('Y-m-d H:i:s');
        
        $result = $conn->query("SELECT COUNT(*) as total FROM productos");
        $reporte['total_productos'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT COUNT(*) as total FROM productos WHERE estado = 'activo'");
        $reporte['productos_activos'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT COUNT(*) as total FROM productos WHERE stock <= stock_minimo");
        $reporte['productos_bajo_stock'] = $result->fetch_assoc()['total'];
        
        $result = $conn->query("SELECT SUM(stock) as total FROM productos WHERE estado = 'activo'");
        $reporte['stock_total'] = $result->fetch_assoc()['total'] ?? 0;
        
        $result = $conn->query("SELECT c.nombre as categoria, COUNT(p.id_producto) as cantidad 
                               FROM categorias_productos c
                               LEFT JOIN productos p ON c.id_categoria = p.id_categoria
                               GROUP BY c.id_categoria, c.nombre");
        $reporte['productos_por_categoria'] = $result->fetch_all(MYSQLI_ASSOC);
        
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Tipo de reporte no válido']);
        $conn->close();
        exit;
}

$conn->close();
echo json_encode(['success' => true, 'reporte' => $reporte]);
?>

