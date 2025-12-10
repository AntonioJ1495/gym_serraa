<?php
require_once 'config.php';

// Inicializar variables
$productos = [];
$categorias = [];
$categoriaFiltro = $_GET['categoria'] ?? 'todas';
$busqueda = $_GET['busqueda'] ?? '';
$tablasExisten = true;
$errorTablas = '';

// Verificar si las tablas existen
$conn = getConnection();

// Verificar tabla productos
$result = $conn->query("SHOW TABLES LIKE 'productos'");
if (!$result || $result->num_rows === 0) {
    $tablasExisten = false;
    $errorTablas = 'La tabla "productos" no existe. Por favor ejecuta el script productos_ventas.sql en la base de datos.';
} else {
    // Verificar si la columna estado existe
    $result = $conn->query("SHOW COLUMNS FROM productos WHERE Field = 'estado'");
    if (!$result || $result->num_rows === 0) {
        $tablasExisten = false;
        $errorTablas = 'La columna "estado" no existe en la tabla productos. Por favor ejecuta el script productos_ventas.sql para actualizar la estructura.';
    }
}

// Verificar tabla categorias_productos
if ($tablasExisten) {
    $result = $conn->query("SHOW TABLES LIKE 'categorias_productos'");
    if (!$result || $result->num_rows === 0) {
        $tablasExisten = false;
        $errorTablas = 'La tabla "categorias_productos" no existe. Por favor ejecuta el script productos_ventas.sql en la base de datos.';
    }
}

// Obtener productos activos solo si las tablas existen
if ($tablasExisten) {
    try {
        $query = "SELECT p.*, c.nombre as categoria_nombre 
                  FROM productos p 
                  INNER JOIN categorias_productos c ON p.id_categoria = c.id_categoria 
                  WHERE p.estado = 'activo'";

        if ($categoriaFiltro !== 'todas') {
            $query .= " AND c.nombre = ?";
        }

        if (!empty($busqueda)) {
            $query .= " AND (p.nombre LIKE ? OR p.descripcion LIKE ?)";
        }

        $query .= " ORDER BY p.fecha_creacion DESC";

        $stmt = $conn->prepare($query);

        if ($categoriaFiltro !== 'todas' && !empty($busqueda)) {
            $busquedaParam = "%$busqueda%";
            $stmt->bind_param("sss", $categoriaFiltro, $busquedaParam, $busquedaParam);
        } elseif ($categoriaFiltro !== 'todas') {
            $stmt->bind_param("s", $categoriaFiltro);
        } elseif (!empty($busqueda)) {
            $busquedaParam = "%$busqueda%";
            $stmt->bind_param("ss", $busquedaParam, $busquedaParam);
        }

        $stmt->execute();
        $productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Obtener categorías
        $result = $conn->query("SELECT * FROM categorias_productos ORDER BY nombre");
        if ($result) {
            $categorias = $result->fetch_all(MYSQLI_ASSOC);
            $result->close();
        }
    } catch (Exception $e) {
        $tablasExisten = false;
        $errorTablas = 'Error al consultar productos: ' . $e->getMessage();
    }
}

$conn->close();

$usuarioActual = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda Gym Serra - Ropa deportiva, equipamiento y suplementos para tu entrenamiento">
    <title>Tienda - Gym Serra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Animaciones y transiciones mejoradas */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        /* Hero Section Mejorado */
        .hero-shop {
            background: url('assets/1111.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
        }
        .hero-shop::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: transparent;
            animation: pulse 4s ease-in-out infinite;
        }
        .hero-shop::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: transparent;
            animation: shimmer 3s infinite;
        }
        
        /* Tarjetas de Producto Mejoradas */
        .product-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out backwards;
        }
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }
        .product-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: transparent;
            transition: left 0.5s;
            z-index: 1;
        }
        .product-card:hover::before {
            left: 100%;
        }
        .product-image {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .product-card:hover .product-image {
            transform: scale(1.1);
        }
        .product-card .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 1;
        }
        .product-card:hover .product-overlay {
            opacity: 1;
        }
        
        /* Badges Mejorados */
        .category-badge {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .category-badge:hover {
            transform: scale(1.1) rotate(2deg);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        .stock-badge {
            animation: pulse 2s ease-in-out infinite;
        }
        
        /* Filtros Mejorados */
        .filter-chip {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .filter-chip::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .filter-chip:hover::before {
            width: 300px;
            height: 300px;
        }
        .filter-chip:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .filter-chip.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
            transform: scale(1.05);
        }
        .filter-chip.active::before {
            background: rgba(255, 255, 255, 0.2);
        }
        
        /* Barra de Búsqueda Mejorada */
        .search-container {
            position: relative;
        }
        .search-container input:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1), 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .search-icon {
            transition: transform 0.3s;
        }
        .search-container:focus-within .search-icon {
            transform: scale(1.2) rotate(15deg);
        }
        
        /* Carrito Flotante Mejorado */
        #carrito-flotante {
            animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .cart-item-enter {
            animation: slideIn 0.3s ease;
        }
        .cart-item {
            transition: all 0.3s;
        }
        .cart-item:hover {
            background: rgba(0, 0, 0, 0.02);
            transform: translateX(5px);
        }
        
        /* Botón de Carrito Flotante */
        #carrito-boton {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.4);
        }
        #carrito-boton:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.6);
        }
        #carrito-boton:active {
            transform: scale(0.95);
        }
        #carrito-contador {
            animation: pulse 1s ease-in-out infinite;
        }
        
        /* Botones Mejorados */
        .btn-primary {
            background: #2563eb;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
        }
        .btn-primary:active {
            transform: translateY(0);
        }
        
        /* Efectos de carga */
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        /* Mejoras de accesibilidad */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* Responsive mejorado */
        @media (max-width: 768px) {
            .hero-shop {
                background-attachment: scroll;
            }
            .hero-shop h1 {
                font-size: 2.5rem;
            }
            .product-card:hover {
                transform: translateY(-4px);
            }
            #carrito-flotante {
                bottom: 0;
                right: 0;
                left: 0;
                max-width: 100%;
                border-radius: 2rem 2rem 0 0;
                max-height: 90vh;
            }
            #carrito-boton {
                bottom: 1rem;
                right: 1rem;
                width: 4rem;
                height: 4rem;
            }
            .filter-chip {
                font-size: 0.75rem;
                padding: 0.5rem 1rem;
            }
            .product-card {
                border-radius: 1.5rem;
            }
        }
        
        @media (max-width: 640px) {
            .hero-shop h1 {
                font-size: 2rem;
            }
            .hero-shop p {
                font-size: 1rem;
            }
            .grid {
                gap: 1rem;
            }
        }
        
        /* Scroll suave para el carrito */
        #carrito-items {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
        #carrito-items::-webkit-scrollbar {
            width: 6px;
        }
        #carrito-items::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        #carrito-items::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        #carrito-items::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar Mejorado -->
    <header class="navbar fixed w-full z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="nav-surface flex items-center justify-between py-3 md:py-4">
                <div class="flex items-center gap-8">
                    <a href="principal.html" class="flex items-center gap-3 group">
                        <img src="assets/logo-gym-serra.jpg" alt="Gym Serra" class="h-12 w-auto object-contain transition-transform group-hover:scale-110">
                        <span class="nav-brand text-xl md:text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">Gym Serra</span>
                    </a>
                    <nav class="hidden md:flex items-center gap-6">
                        <a href="principal.html" class="nav-link hover:text-blue-600 transition-colors">Inicio</a>
                        <a href="principal.html#servicios" class="nav-link hover:text-blue-600 transition-colors">Servicios</a>
                        <a href="principal.html#precios" class="nav-link hover:text-blue-600 transition-colors">Precios</a>
                        <a href="tienda.php" class="nav-link text-blue-600 font-bold px-4 py-2 bg-blue-50 rounded-full">🛒 Tienda</a>
                    </nav>
                </div>
                <div class="flex items-center gap-4">
                    <?php if ($usuarioActual): ?>
                        <div class="hidden md:flex items-center gap-4">
                            <div class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-50 to-purple-50 rounded-full">
                                <span class="text-gray-700 font-semibold">👋 Hola, <?php echo htmlspecialchars($usuarioActual['nombre']); ?></span>
                            </div>
                            <a href="perfil.php" class="px-4 py-2 text-blue-600 hover:text-blue-800 font-semibold hover:bg-blue-50 rounded-lg transition">Mi Perfil</a>
                            <a href="logout.php" class="px-4 py-2 text-red-600 hover:text-red-800 font-semibold hover:bg-red-50 rounded-lg transition">Salir</a>
                        </div>
                    <?php else: ?>
                        <a href="login.php?redirect=tienda.php" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full font-bold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                            Iniciar Sesión
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section Mejorado -->
    <section class="hero-shop relative pt-24 pb-20 md:pt-32 md:pb-28 text-white">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-block mb-6 animate-fade-in">
                    <span class="px-6 py-2 bg-white/20 backdrop-blur-md rounded-full text-sm font-bold uppercase tracking-wider border border-white/30">
                        🏆 Tienda Oficial
                    </span>
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold mb-6 animate-fade-in leading-tight">
                    <span class="text-white">
                        Tienda Gym Serra
                    </span>
                </h1>
                <p class="text-xl md:text-3xl text-white/95 mb-10 font-medium animate-fade-in max-w-3xl mx-auto leading-relaxed">
                    Equipamiento profesional, ropa deportiva y suplementos de <span class="font-bold text-yellow-300">primera calidad</span> para alcanzar tus metas
                </p>
                <div class="flex flex-wrap justify-center gap-4 mb-8 animate-fade-in">
                    <span class="px-6 py-3 bg-white/25 backdrop-blur-md rounded-full text-sm font-bold border border-white/40 shadow-lg hover:bg-white/30 transition-all transform hover:scale-105">
                        🚚 Envío Gratis +$500
                    </span>
                    <span class="px-6 py-3 bg-white/25 backdrop-blur-md rounded-full text-sm font-bold border border-white/40 shadow-lg hover:bg-white/30 transition-all transform hover:scale-105">
                        ✅ Garantía de Calidad
                    </span>
                    <span class="px-6 py-3 bg-white/25 backdrop-blur-md rounded-full text-sm font-bold border border-white/40 shadow-lg hover:bg-white/30 transition-all transform hover:scale-105">
                        🔒 Pago 100% Seguro
                    </span>
                    <span class="px-6 py-3 bg-white/25 backdrop-blur-md rounded-full text-sm font-bold border border-white/40 shadow-lg hover:bg-white/30 transition-all transform hover:scale-105">
                        ⚡ Entrega Rápida
                    </span>
                </div>
                <div class="animate-fade-in">
                    <a href="#productos" class="inline-block px-8 py-4 bg-white text-blue-600 rounded-full font-bold text-lg shadow-2xl hover:bg-blue-50 transform hover:scale-105 transition-all">
                        Explorar Productos ↓
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute inset-0"></div>
        <!-- Partículas decorativas -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-2 h-2 bg-white/30 rounded-full animate-pulse" style="animation-delay: 0s;"></div>
            <div class="absolute top-40 right-20 w-3 h-3 bg-white/20 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-32 left-1/4 w-2 h-2 bg-white/30 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-20 right-1/3 w-3 h-3 bg-white/20 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
        </div>
    </section>

    <!-- Contenido Principal -->
    <div class="max-w-7xl mx-auto px-4 py-8 -mt-8 relative z-20">

        <?php if (!$tablasExisten): ?>
            <!-- Mensaje de Error -->
            <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-8 rounded-lg">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-lg font-semibold text-red-800 mb-2">Configuración Requerida</h3>
                        <p class="text-red-700 mb-4"><?php echo htmlspecialchars($errorTablas); ?></p>
                        <div class="bg-white p-4 rounded border border-red-200">
                            <p class="text-sm text-gray-700 mb-2"><strong>Pasos para solucionar:</strong></p>
                            <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1">
                                <li>Abre phpMyAdmin o tu cliente MySQL</li>
                                <li>Selecciona la base de datos <code class="bg-gray-100 px-1 rounded">gym_acrobatico</code></li>
                                <li>Ve a la pestaña "SQL"</li>
                                <li>Copia y pega el contenido del archivo <code class="bg-gray-100 px-1 rounded">productos_ventas.sql</code></li>
                                <li>Ejecuta el script</li>
                                <li>Recarga esta página</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Filtros y Búsqueda Mejorados -->
        <?php if ($tablasExisten): ?>
        <div id="productos" class="bg-white rounded-3xl shadow-2xl p-6 md:p-8 mb-10 border border-gray-100 relative overflow-hidden">
            
            <div class="relative z-10">
                <!-- Barra de búsqueda mejorada -->
                <div class="mb-8">
                    <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">
                        🔍 Buscar Productos
                    </label>
                    <form method="GET" class="flex flex-col md:flex-row gap-3">
                        <input type="hidden" name="categoria" value="<?php echo htmlspecialchars($categoriaFiltro); ?>">
                        <div class="flex-1 relative search-container">
                            <svg class="search-icon absolute left-4 top-1/2 transform -translate-y-1/2 w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" name="busqueda" placeholder="Buscar por nombre, marca, descripción..." 
                                   value="<?php echo htmlspecialchars($busqueda); ?>"
                                   class="w-full pl-14 pr-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-lg">
                        </div>
                        <button type="submit" class="btn-primary px-8 py-4 text-white rounded-2xl font-bold shadow-xl relative overflow-hidden">
                            <span class="relative z-10 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Buscar
                            </span>
                        </button>
                        <?php if ($categoriaFiltro !== 'todas' || !empty($busqueda)): ?>
                            <a href="tienda.php" class="px-6 py-4 bg-gray-100 text-gray-700 rounded-2xl hover:bg-gray-200 font-bold transition-all flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Limpiar
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                
                <!-- Filtros por categoría mejorados -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-4 uppercase tracking-wide">
                        📦 Categorías
                    </label>
                    <div class="flex flex-wrap gap-3">
                        <a href="tienda.php<?php echo !empty($busqueda) ? '?busqueda=' . urlencode($busqueda) : ''; ?>" 
                           class="filter-chip px-6 py-3 rounded-full text-sm font-bold relative z-10 <?php echo $categoriaFiltro === 'todas' ? 'active' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                            <span class="relative z-10">✨ Todas</span>
                        </a>
                        <?php foreach ($categorias as $cat): ?>
                            <a href="tienda.php?categoria=<?php echo urlencode($cat['nombre']); ?><?php echo !empty($busqueda) ? '&busqueda=' . urlencode($busqueda) : ''; ?>" 
                               class="filter-chip px-6 py-3 rounded-full text-sm font-bold relative z-10 <?php echo $categoriaFiltro === $cat['nombre'] ? 'active' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                                <span class="relative z-10"><?php echo htmlspecialchars($cat['nombre']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid de Productos Mejorado -->
        <?php if (empty($productos) && $tablasExisten): ?>
            <div class="bg-white rounded-3xl shadow-xl p-16 text-center border-2 border-dashed border-gray-200">
                <div class="inline-block p-6 bg-blue-100 rounded-full mb-6">
                    <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <p class="text-gray-600 text-2xl font-bold mb-3">No se encontraron productos</p>
                <p class="text-gray-400 text-lg">Intenta con otros filtros o términos de búsqueda</p>
                <a href="tienda.php" class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition">
                    Ver todos los productos
                </a>
            </div>
        <?php elseif ($tablasExisten): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 md:gap-8">
                <?php foreach ($productos as $producto): ?>
                    <div class="product-card bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 group">
                        <!-- Imagen del producto -->
                        <div class="relative h-64 bg-gray-100 overflow-hidden">
                            <?php if ($producto['imagen']): ?>
                                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                     alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                     class="product-image w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-blue-50">
                                    <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <!-- Overlay para hover -->
                            <div class="product-overlay"></div>
                            
                            <!-- Badge de categoría -->
                            <div class="absolute top-4 left-4 z-20">
                                <span class="category-badge px-4 py-2 bg-white/95 backdrop-blur-md text-blue-600 text-xs font-bold uppercase rounded-full shadow-lg border border-white/50">
                                    <?php echo htmlspecialchars($producto['categoria_nombre']); ?>
                                </span>
                            </div>
                            
                            <!-- Badge de stock -->
                            <?php if ($producto['stock'] <= 0): ?>
                                <div class="absolute top-4 right-4 z-20">
                                    <span class="stock-badge px-4 py-2 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        ⚠️ Agotado
                                    </span>
                                </div>
                            <?php elseif ($producto['stock'] < 5): ?>
                                <div class="absolute top-4 right-4 z-20">
                                    <span class="stock-badge px-4 py-2 bg-orange-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        🔥 Últimas <?php echo $producto['stock']; ?>
                                    </span>
                                </div>
                            <?php elseif ($producto['stock'] >= 10): ?>
                                <div class="absolute top-4 right-4 z-20">
                                    <span class="px-4 py-2 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        ✅ Disponible
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Contenido de la tarjeta -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 min-h-[3.5rem] group-hover:text-blue-600 transition-colors">
                                <?php echo htmlspecialchars($producto['nombre']); ?>
                            </h3>
                            <p class="text-sm text-gray-600 mb-5 line-clamp-2 min-h-[2.5rem] leading-relaxed">
                                <?php echo htmlspecialchars($producto['descripcion'] ?? 'Producto de calidad premium'); ?>
                            </p>
                            
                            <!-- Precio y stock -->
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <p class="text-3xl font-extrabold text-blue-600 mb-1">
                                        $<?php echo number_format($producto['precio'], 2); ?>
                                    </p>
                                    <p class="text-xs text-gray-500 font-medium">
                                        📦 <?php echo $producto['stock']; ?> disponibles
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Botón de agregar mejorado -->
                            <button onclick="agregarAlCarrito(<?php echo $producto['id_producto']; ?>, '<?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES); ?>', <?php echo $producto['precio']; ?>, <?php echo $producto['stock']; ?>)" 
                                    class="btn-primary w-full px-4 py-4 text-white rounded-2xl font-bold shadow-xl relative overflow-hidden disabled:opacity-50 disabled:cursor-not-allowed"
                                    <?php echo $producto['stock'] <= 0 ? 'disabled' : ''; ?>>
                                <span class="relative z-10 flex items-center justify-center gap-3">
                                    <?php if ($producto['stock'] > 0): ?>
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        Agregar al carrito
                                    <?php else: ?>
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Sin stock
                                    <?php endif; ?>
                                </span>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php endif; // Cierre de if ($tablasExisten) ?>
    </div>

    <!-- Carrito Flotante Mejorado -->
    <div id="carrito-flotante" class="fixed bottom-4 right-4 bg-white rounded-3xl shadow-2xl w-full max-w-md max-h-[85vh] hidden z-50 border-2 border-gray-100 overflow-hidden flex flex-col">
        <!-- Header del carrito -->
        <div class="p-6 border-b-2 border-gray-100 bg-blue-600 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white/20 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Carrito de Compras</h3>
                    <p id="carrito-items-count" class="text-sm text-white/80">0 productos</p>
                </div>
            </div>
            <button onclick="cerrarCarrito()" class="p-2 hover:bg-white/20 rounded-full transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <!-- Items del carrito -->
        <div id="carrito-items" class="flex-1 p-4 overflow-y-auto bg-gray-50">
            <div class="text-center py-12">
                <div class="inline-block p-4 bg-gray-200 rounded-full mb-4">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg font-semibold mb-2">Tu carrito está vacío</p>
                <p class="text-gray-400 text-sm">Agrega productos para comenzar</p>
            </div>
        </div>
        
        <!-- Footer del carrito -->
        <div class="p-6 border-t-2 border-gray-100 bg-white">
            <div class="flex items-center justify-between mb-4 p-4 bg-blue-50 rounded-2xl">
                <span class="text-lg font-bold text-gray-700">Total:</span>
                <span id="carrito-total" class="text-3xl font-extrabold text-blue-600">$0.00</span>
            </div>
            <button onclick="procesarCompra()" 
                    class="w-full px-6 py-4 bg-green-500 text-white rounded-2xl font-bold shadow-xl hover:bg-green-600 transition-all transform hover:scale-105 flex items-center justify-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Realizar Compra
            </button>
            <p class="text-xs text-gray-500 text-center mt-3">🔒 Pago seguro y encriptado</p>
        </div>
    </div>

    <!-- Botón flotante del carrito mejorado -->
    <button id="carrito-boton" onclick="toggleCarrito()" 
            class="fixed bottom-6 right-6 bg-blue-600 text-white rounded-full w-20 h-20 shadow-2xl z-40 flex items-center justify-center group">
        <svg class="w-8 h-8 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <span id="carrito-contador" class="absolute -top-2 -right-2 bg-red-500 text-white text-sm font-bold rounded-full w-7 h-7 flex items-center justify-center border-2 border-white shadow-lg hidden">0</span>
    </button>

    <script>
        let carrito = JSON.parse(localStorage.getItem('carrito_gymserra') || '[]');

        function actualizarCarrito() {
            localStorage.setItem('carrito_gymserra', JSON.stringify(carrito));
            renderizarCarrito();
        }

        function agregarAlCarrito(id, nombre, precio, stock) {
            const itemExistente = carrito.find(item => item.id === id);
            
            if (itemExistente) {
                if (itemExistente.cantidad >= stock) {
                    mostrarNotificacion('No hay suficiente stock disponible', 'error');
                    return;
                }
                itemExistente.cantidad++;
            } else {
                carrito.push({ id, nombre, precio, cantidad: 1, stock });
            }
            
            actualizarCarrito();
            mostrarNotificacion('✅ Producto agregado al carrito', 'success');
            
            // Animación del botón del carrito
            const botonCarrito = document.getElementById('carrito-boton');
            if (botonCarrito) {
                botonCarrito.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    botonCarrito.style.transform = '';
                }, 300);
            }
        }
        
        function mostrarNotificacion(mensaje, tipo) {
            // Crear notificación temporal
            const notificacion = document.createElement('div');
            notificacion.className = `fixed top-24 right-4 md:right-6 z-50 px-6 py-4 rounded-2xl shadow-2xl font-bold text-white transform transition-all ${
                tipo === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notificacion.textContent = mensaje;
            notificacion.style.animation = 'slideIn 0.3s ease';
            document.body.appendChild(notificacion);
            
            setTimeout(() => {
                notificacion.style.opacity = '0';
                notificacion.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notificacion);
                }, 300);
            }, 3000);
        }

        function renderizarCarrito() {
            const contenedor = document.getElementById('carrito-items');
            const total = document.getElementById('carrito-total');
            const contador = document.getElementById('carrito-contador');
            
            let totalPrecio = 0;
            let totalItems = 0;

            if (carrito.length === 0) {
                contenedor.innerHTML = `
                    <div class="text-center py-12">
                        <div class="inline-block p-4 bg-gray-200 rounded-full mb-4">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-500 text-lg font-semibold mb-2">Tu carrito está vacío</p>
                        <p class="text-gray-400 text-sm">Agrega productos para comenzar</p>
                    </div>
                `;
                contador.classList.add('hidden');
                const itemsCount = document.getElementById('carrito-items-count');
                if (itemsCount) {
                    itemsCount.textContent = '0 productos';
                }
            } else {
                contenedor.innerHTML = carrito.map(item => {
                    const subtotal = item.precio * item.cantidad;
                    totalPrecio += subtotal;
                    totalItems += item.cantidad;
                    
                    return `
                        <div class="cart-item bg-white rounded-2xl p-4 mb-4 shadow-md border border-gray-100">
                            <div class="flex items-start gap-4">
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 mb-1 text-lg">${item.nombre}</h4>
                                    <p class="text-sm text-gray-600 mb-3">$${item.precio.toFixed(2)} c/u</p>
                                    
                                    <!-- Controles de cantidad mejorados -->
                                    <div class="flex items-center gap-3 mb-3">
                                        <button onclick="cambiarCantidad(${item.id}, -1)" 
                                                class="w-10 h-10 bg-gray-100 rounded-xl hover:bg-gray-200 font-bold text-gray-700 transition-all flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <span class="w-12 text-center font-bold text-lg text-gray-900">${item.cantidad}</span>
                                        <button onclick="cambiarCantidad(${item.id}, 1)" 
                                                class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl hover:bg-blue-200 font-bold transition-all flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <!-- Subtotal -->
                                    <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                                        <span class="text-sm text-gray-600">Subtotal:</span>
                                        <p class="font-bold text-lg text-blue-600">$${subtotal.toFixed(2)}</p>
                                    </div>
                                </div>
                                
                                <!-- Botón eliminar -->
                                <button onclick="eliminarDelCarrito(${item.id})" 
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
                
                // Actualizar contador y cantidad de items
                contador.textContent = totalItems;
                contador.classList.remove('hidden');
                
                const itemsCount = document.getElementById('carrito-items-count');
                if (itemsCount) {
                    itemsCount.textContent = totalItems === 1 ? '1 producto' : `${totalItems} productos`;
                }
            }
            
            total.textContent = `$${totalPrecio.toFixed(2)}`;
        }

        function cambiarCantidad(id, cambio) {
            const item = carrito.find(i => i.id === id);
            if (!item) return;
            
            const nuevaCantidad = item.cantidad + cambio;
            if (nuevaCantidad <= 0) {
                eliminarDelCarrito(id);
            } else if (nuevaCantidad > item.stock) {
                mostrarNotificacion('No hay suficiente stock disponible', 'error');
            } else {
                item.cantidad = nuevaCantidad;
                actualizarCarrito();
            }
        }

        function eliminarDelCarrito(id) {
            const item = carrito.find(i => i.id === id);
            if (item) {
                carrito = carrito.filter(item => item.id !== id);
                actualizarCarrito();
                mostrarNotificacion('Producto eliminado del carrito', 'success');
            }
        }

        function toggleCarrito() {
            const carritoDiv = document.getElementById('carrito-flotante');
            carritoDiv.classList.toggle('hidden');
        }

        function cerrarCarrito() {
            document.getElementById('carrito-flotante').classList.add('hidden');
        }

        function procesarCompra() {
            <?php if (!$usuarioActual): ?>
                mostrarNotificacion('Debes iniciar sesión para realizar una compra', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php?redirect=tienda.php';
                }, 2000);
                return;
            <?php endif; ?>
            
            if (carrito.length === 0) {
                mostrarNotificacion('El carrito está vacío', 'error');
                return;
            }

            if (!confirm('¿Confirmar compra de ' + carrito.reduce((sum, item) => sum + item.cantidad, 0) + ' productos por un total de $' + carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0).toFixed(2) + '?')) return;

            fetch('api_ventas.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'crear_venta',
                    items: carrito,
                    metodo_pago: 'efectivo' // Por defecto, se puede cambiar después
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mostrarNotificacion('🎉 ¡Compra realizada exitosamente!', 'success');
                    carrito = [];
                    actualizarCarrito();
                    setTimeout(() => {
                        cerrarCarrito();
                    }, 2000);
                } else {
                    mostrarNotificacion('Error: ' + (data.message || 'No se pudo procesar la compra'), 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al procesar la compra');
            });
        }

        // Inicializar carrito al cargar
        renderizarCarrito();
    </script>
</body>
</html>

