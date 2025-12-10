<?php
/**
 * Script para crear las tablas de ventas automáticamente
 * Ejecutar este archivo una vez desde el navegador o desde la línea de comandos
 */

require_once 'config.php';

$conn = getConnection();

// Verificar si las tablas ya existen
$tablasExisten = true;
$tablasCreadas = [];

// Verificar tabla ventas
$result = $conn->query("SHOW TABLES LIKE 'ventas'");
if (!$result || $result->num_rows === 0) {
    $tablasExisten = false;
}

// Verificar tabla detalle_ventas
$result = $conn->query("SHOW TABLES LIKE 'detalle_ventas'");
if (!$result || $result->num_rows === 0) {
    $tablasExisten = false;
}

if ($tablasExisten) {
    echo "<h2>✅ Las tablas de ventas ya existen en la base de datos.</h2>";
    echo "<p>No es necesario crear las tablas nuevamente.</p>";
    $conn->close();
    exit;
}

// Crear las tablas
try {
    // Tabla de ventas
    $sql_ventas = "CREATE TABLE IF NOT EXISTS `ventas` (
      `id_venta` int(11) NOT NULL AUTO_INCREMENT,
      `id_usuario` int(11) NOT NULL COMMENT 'Usuario que realiza la compra',
      `id_vendedor` int(11) NOT NULL COMMENT 'Usuario que procesa la venta (puede ser el mismo que compra)',
      `total` decimal(10,2) NOT NULL DEFAULT 0.00,
      `metodo_pago` varchar(50) NOT NULL DEFAULT 'efectivo' COMMENT 'efectivo, tarjeta, transferencia, etc.',
      `estado` varchar(20) NOT NULL DEFAULT 'completada' COMMENT 'completada, cancelada, pendiente',
      `notas` text DEFAULT NULL COMMENT 'Notas adicionales sobre la venta',
      `fecha_venta` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id_venta`),
      KEY `idx_usuario` (`id_usuario`),
      KEY `idx_vendedor` (`id_vendedor`),
      KEY `idx_fecha` (`fecha_venta`),
      KEY `idx_estado` (`estado`),
      CONSTRAINT `fk_ventas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT ON UPDATE CASCADE,
      CONSTRAINT `fk_ventas_vendedor` FOREIGN KEY (`id_vendedor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql_ventas)) {
        $tablasCreadas[] = 'ventas';
        echo "<p>✅ Tabla 'ventas' creada exitosamente.</p>";
    } else {
        throw new Exception("Error al crear tabla ventas: " . $conn->error);
    }
    
    // Tabla de detalles de venta
    $sql_detalle = "CREATE TABLE IF NOT EXISTS `detalle_ventas` (
      `id_detalle` int(11) NOT NULL AUTO_INCREMENT,
      `id_venta` int(11) NOT NULL,
      `id_producto` int(11) NOT NULL,
      `cantidad` int(11) NOT NULL DEFAULT 1,
      `precio_unitario` decimal(10,2) NOT NULL COMMENT 'Precio al momento de la venta',
      `subtotal` decimal(10,2) NOT NULL COMMENT 'cantidad * precio_unitario',
      PRIMARY KEY (`id_detalle`),
      KEY `idx_venta` (`id_venta`),
      KEY `idx_producto` (`id_producto`),
      CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE ON UPDATE CASCADE,
      CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql_detalle)) {
        $tablasCreadas[] = 'detalle_ventas';
        echo "<p>✅ Tabla 'detalle_ventas' creada exitosamente.</p>";
    } else {
        throw new Exception("Error al crear tabla detalle_ventas: " . $conn->error);
    }
    
    // Crear índices adicionales
    $indices = [
        "CREATE INDEX IF NOT EXISTS `idx_ventas_fecha_estado` ON `ventas` (`fecha_venta`, `estado`)",
        "CREATE INDEX IF NOT EXISTS `idx_detalle_venta_producto` ON `detalle_ventas` (`id_venta`, `id_producto`)"
    ];
    
    foreach ($indices as $index_sql) {
        // MySQL no soporta IF NOT EXISTS para índices, así que usamos un try-catch
        @$conn->query($index_sql);
    }
    
    echo "<h2>✅ ¡Tablas creadas exitosamente!</h2>";
    echo "<p>Las siguientes tablas han sido creadas:</p>";
    echo "<ul>";
    foreach ($tablasCreadas as $tabla) {
        echo "<li><strong>$tabla</strong></li>";
    }
    echo "</ul>";
    echo "<p>Ahora puedes realizar compras en la tienda sin problemas.</p>";
    echo "<p><a href='tienda.php'>Volver a la tienda</a></p>";
    
} catch (Exception $e) {
    echo "<h2>❌ Error al crear las tablas</h2>";
    echo "<p style='color: red;'>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Por favor, verifica que:</p>";
    echo "<ul>";
    echo "<li>La base de datos 'gym_acrobatico' existe</li>";
    echo "<li>Las tablas 'usuarios' y 'productos' existen</li>";
    echo "<li>Tienes permisos para crear tablas</li>";
    echo "</ul>";
    echo "<p>Alternativamente, puedes ejecutar el script SQL manualmente desde phpMyAdmin:</p>";
    echo "<p><a href='crear_tablas_ventas.sql' download>Descargar script SQL</a></p>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Tablas de Ventas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2 {
            color: #2563eb;
        }
        ul {
            line-height: 1.8;
        }
        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
</body>
</html>

