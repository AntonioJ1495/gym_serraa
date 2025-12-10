<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php?redirect=panel_admin.php');
    exit;
}

if (!isAdminUser()) {
    http_response_code(403);
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Acceso Restringido - Gym Serra</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center max-w-md">
            <div class="text-6xl mb-4">🔒</div>
            <h1 class="text-2xl font-bold text-gray-900 mb-4">Acceso Restringido</h1>
            <p class="text-gray-600 mb-6">No tienes permisos para acceder al panel de administración.</p>
            <a href="principal.html" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 transition">Volver al inicio</a>
        </div>
    </body>
    </html>';
    exit;
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Gym Serra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .admin-section {
            animation: fadeIn 0.4s ease-out;
        }
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #fff;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-gray-900 to-gray-800 text-white shadow-xl flex flex-col">
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center gap-3 mb-2">
                    <img src="assets/logo-gym-serra.jpg" alt="Gym Serra" class="h-10 w-auto object-contain rounded-lg">
                    <h2 class="text-xl font-bold">Gym Serra</h2>
                </div>
                <p class="text-sm text-gray-400">Panel de Administración</p>
            </div>
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="#productos" id="menu-productos" class="sidebar-link active flex items-center gap-3 px-4 py-3 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Productos
                        </a>
                    </li>
                    <li>
                        <a href="#usuarios" id="menu-usuarios" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            Usuarios
                        </a>
                    </li>
                    <li>
                        <a href="#ventas" id="menu-ventas" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Gráficas de Ventas
                        </a>
                    </li>
                    <li>
                        <a href="#reportes" id="menu-reportes" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Reportes
                        </a>
                    </li>
                    <li>
                        <a href="#personal" id="menu-personal" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Gestión de Personal
                        </a>
                    </li>
                    <li>
                        <a href="#mantenimiento" id="menu-mantenimiento" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Mantenimiento
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="mt-auto p-4 border-t border-gray-700">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                        <span class="text-white font-bold"><?php echo strtoupper(substr($user['nombre'], 0, 1)); ?></span>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($user['nombre'] . ' ' . $user['apellido']); ?></p>
                        <p class="text-xs text-gray-400">Administrador</p>
                    </div>
                </div>
                <a href="principal.html" class="block w-full text-center px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg transition text-sm font-medium">
                    Volver al sitio
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Sección de Productos -->
            <section id="productos-section" class="admin-section">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestión de Productos</h1>
                    <p class="text-gray-600">Administra los productos de la tienda</p>
                </div>

                <!-- Formulario de Producto -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span id="form-title">Agregar Nuevo Producto</span>
                    </h2>
                    <form id="product-form" class="space-y-4">
                        <input type="hidden" id="product-id" name="id">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre del Producto *</label>
                                <input type="text" id="nombre" name="nombre" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">Categoría *</label>
                                <select id="categoria" name="id_categoria" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                    <option value="">Cargando categorías...</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
                            <textarea id="descripcion" name="descripcion" rows="3"
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"></textarea>
                        </div>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label for="precio" class="block text-sm font-semibold text-gray-700 mb-2">Precio (MXN) *</label>
                                <input type="number" id="precio" name="precio" step="0.01" min="0" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">Stock *</label>
                                <input type="number" id="stock" name="stock" min="0" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="stock_minimo" class="block text-sm font-semibold text-gray-700 mb-2">Stock Mínimo</label>
                                <input type="number" id="stock_minimo" name="stock_minimo" min="0" value="5"
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div>
                            <label for="imagen" class="block text-sm font-semibold text-gray-700 mb-2">URL de Imagen</label>
                            <input type="text" id="imagen" name="imagen" placeholder="Ej: assets/producto.jpg"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
                            <select id="estado" name="estado"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <span id="submit-text">Guardar Producto</span>
                            </button>
                            <button type="button" id="cancel-edit" class="hidden px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Lista de Productos -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Lista de Productos</h2>
                        <div class="flex gap-2">
                            <select id="filter-estado" class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="todos">Todos</option>
                                <option value="activo">Activos</option>
                                <option value="inactivo">Inactivos</option>
                            </select>
                        </div>
                    </div>
                    <div id="product-list" class="space-y-4">
                        <div class="text-center py-8 text-gray-500">Cargando productos...</div>
                    </div>
                </div>
            </section>

            <!-- Sección de Usuarios -->
            <section id="usuarios-section" class="admin-section hidden">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestión de Usuarios</h1>
                    <p class="text-gray-600">Administra los usuarios y sus membresías</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Lista de Usuarios</h2>
                        <input type="text" id="search-usuario" placeholder="Buscar usuario..." 
                               class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div id="user-list" class="space-y-4">
                        <div class="text-center py-8 text-gray-500">Cargando usuarios...</div>
                    </div>
                </div>
            </section>

            <!-- Sección de Ventas -->
            <section id="ventas-section" class="admin-section hidden">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Gráficas de Ventas</h1>
                    <p class="text-gray-600">Análisis y estadísticas de ventas</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Ventas por Período</h3>
                        <div style="height: 500px; position: relative;">
                            <canvas id="sales-chart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Productos Más Vendidos</h3>
                        <div style="height: 500px; position: relative;">
                            <canvas id="top-products-chart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 md:col-span-2 lg:col-span-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Ingresos por Categoría</h3>
                        <div style="height: 500px; position: relative;">
                            <canvas id="revenue-category-chart"></canvas>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Sección de Reportes -->
            <section id="reportes-section" class="admin-section hidden">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Generación de Reportes</h1>
                    <p class="text-gray-600">Reportes completos del estado actual del gimnasio</p>
                </div>

                <!-- Grid mejorado de reportes -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-md hover:shadow-xl transition-all p-5 border border-blue-200 cursor-pointer transform hover:scale-105" onclick="generarReporte('general')">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-lg bg-blue-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Reporte General</h3>
                        <p class="text-sm text-gray-600 mb-4">Estadísticas generales del gimnasio</p>
                        <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition text-sm">
                            Generar
                        </button>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-md hover:shadow-xl transition-all p-5 border border-green-200 cursor-pointer transform hover:scale-105" onclick="generarReporte('ventas')">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-lg bg-green-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Reporte de Ventas</h3>
                        <p class="text-sm text-gray-600 mb-4">Análisis detallado de ventas</p>
                        <button class="w-full bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition text-sm">
                            Generar
                        </button>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-md hover:shadow-xl transition-all p-5 border border-purple-200 cursor-pointer transform hover:scale-105" onclick="generarReporte('usuarios')">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-lg bg-purple-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Reporte de Usuarios</h3>
                        <p class="text-sm text-gray-600 mb-4">Usuarios y membresías</p>
                        <button class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-purple-700 transition text-sm">
                            Generar
                        </button>
                    </div>

                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl shadow-md hover:shadow-xl transition-all p-5 border border-orange-200 cursor-pointer transform hover:scale-105" onclick="generarReporte('inventario')">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-12 h-12 rounded-lg bg-orange-600 flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Reporte de Inventario</h3>
                        <p class="text-sm text-gray-600 mb-4">Productos e inventario</p>
                        <button class="w-full bg-orange-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-orange-700 transition text-sm">
                            Generar
                        </button>
                    </div>
                </div>

                <!-- Área de resultado del reporte mejorada -->
                <div id="reporte-resultado" class="hidden bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                        <div>
                            <h3 id="reporte-titulo" class="text-2xl font-bold text-gray-900 mb-2"></h3>
                            <p id="reporte-fecha" class="text-sm text-gray-500"></p>
                        </div>
                        <div class="flex gap-3">
                            <button onclick="imprimirReporte()" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold shadow-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                </svg>
                                Imprimir
                            </button>
                            <button onclick="descargarReporte()" class="flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold shadow-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Descargar PDF
                            </button>
                        </div>
                    </div>
                    <div id="reporte-contenido" class="space-y-6"></div>
                </div>
            </section>

            <!-- Sección de Gestión de Personal -->
            <section id="personal-section" class="admin-section hidden">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestión de Personal</h1>
                    <p class="text-gray-600">Administra el personal del gimnasio</p>
                </div>

                <!-- Formulario de Personal -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span id="form-personal-title">Agregar Nuevo Personal</span>
                    </h2>
                    <form id="personal-form" class="space-y-4">
                        <input type="hidden" id="personal-id" name="id">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="personal-nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre *</label>
                                <input type="text" id="personal-nombre" name="nombre" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="personal-apellido" class="block text-sm font-semibold text-gray-700 mb-2">Apellido *</label>
                                <input type="text" id="personal-apellido" name="apellido" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="personal-cargo" class="block text-sm font-semibold text-gray-700 mb-2">Cargo *</label>
                                <select id="personal-cargo" name="cargo" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                    <option value="">Seleccionar cargo...</option>
                                    <option value="entrenador">Entrenador</option>
                                    <option value="recepcionista">Recepcionista</option>
                                    <option value="limpieza">Limpieza</option>
                                    <option value="mantenimiento">Mantenimiento</option>
                                    <option value="gerente">Gerente</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>
                            <div>
                                <label for="personal-telefono" class="block text-sm font-semibold text-gray-700 mb-2">Teléfono *</label>
                                <input type="tel" id="personal-telefono" name="telefono" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div>
                            <label for="personal-email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" id="personal-email" name="email"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        </div>
                        <div>
                            <label for="personal-estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
                            <select id="personal-estado" name="estado"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="vacaciones">Vacaciones</option>
                            </select>
                        </div>
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <span id="submit-personal-text">Guardar Personal</span>
                            </button>
                            <button type="button" id="cancel-personal-edit" class="hidden px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Lista de Personal -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Lista de Personal</h2>
                        <input type="text" id="search-personal" placeholder="Buscar personal..." 
                               class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div id="personal-list" class="space-y-4">
                        <div class="text-center py-8 text-gray-500">Cargando personal...</div>
                    </div>
                </div>
            </section>

            <!-- Sección de Control de Mantenimiento -->
            <section id="mantenimiento-section" class="admin-section hidden">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Control de Mantenimiento</h1>
                    <p class="text-gray-600">Gestiona el mantenimiento de instalaciones y equipos</p>
                </div>

                <!-- Formulario de Mantenimiento -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span id="form-mantenimiento-title">Registrar Mantenimiento</span>
                    </h2>
                    <form id="mantenimiento-form" class="space-y-4">
                        <input type="hidden" id="mantenimiento-id" name="id">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="mantenimiento-area" class="block text-sm font-semibold text-gray-700 mb-2">Área/Equipo *</label>
                                <input type="text" id="mantenimiento-area" name="area" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="mantenimiento-tipo" class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Mantenimiento *</label>
                                <select id="mantenimiento-tipo" name="tipo" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                    <option value="">Seleccionar tipo...</option>
                                    <option value="preventivo">Preventivo</option>
                                    <option value="correctivo">Correctivo</option>
                                    <option value="rutinario">Rutinario</option>
                                    <option value="emergencia">Emergencia</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="mantenimiento-descripcion" class="block text-sm font-semibold text-gray-700 mb-2">Descripción *</label>
                            <textarea id="mantenimiento-descripcion" name="descripcion" rows="3" required
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"></textarea>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="mantenimiento-fecha" class="block text-sm font-semibold text-gray-700 mb-2">Fecha Programada *</label>
                                <input type="date" id="mantenimiento-fecha" name="fecha_programada" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            </div>
                            <div>
                                <label for="mantenimiento-estado" class="block text-sm font-semibold text-gray-700 mb-2">Estado *</label>
                                <select id="mantenimiento-estado" name="estado" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                    <option value="pendiente">Pendiente</option>
                                    <option value="en_proceso">En Proceso</option>
                                    <option value="completado">Completado</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <span id="submit-mantenimiento-text">Guardar Mantenimiento</span>
                            </button>
                            <button type="button" id="cancel-mantenimiento-edit" class="hidden px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Lista de Mantenimientos -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Registros de Mantenimiento</h2>
                        <div class="flex gap-2">
                            <select id="filter-mantenimiento-estado" class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="todos">Todos</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="en_proceso">En Proceso</option>
                                <option value="completado">Completado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                    </div>
                    <div id="mantenimiento-list" class="space-y-4">
                        <div class="text-center py-8 text-gray-500">Cargando registros...</div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="admin_scripts.js"></script>
</body>
</html>

