// admin_scripts.js - Funcionalidad del panel de administración

document.addEventListener('DOMContentLoaded', function() {
    initializeMenu();
    loadCategorias();
    loadProductos();
    setupProductForm();
    setupFilters();
});

// Inicializar menú lateral
function initializeMenu() {
    const menuItems = ['menu-productos', 'menu-usuarios', 'menu-ventas', 'menu-reportes', 'menu-personal', 'menu-mantenimiento'];
    const sections = ['productos-section', 'usuarios-section', 'ventas-section', 'reportes-section', 'personal-section', 'mantenimiento-section'];
    
    menuItems.forEach((menuId, index) => {
        document.getElementById(menuId).addEventListener('click', function(e) {
            e.preventDefault();
            
            // Actualizar clases activas
            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.classList.remove('active');
            });
            this.classList.add('active');
            
            // Mostrar/ocultar secciones
            sections.forEach((section, i) => {
                const sectionEl = document.getElementById(section);
                if (i === index) {
                    sectionEl.classList.remove('hidden');
                    if (section === 'ventas-section') {
                        loadSalesCharts();
                    } else if (section === 'usuarios-section') {
                        loadUsuarios();
                    } else if (section === 'personal-section') {
                        loadPersonal();
                    } else if (section === 'mantenimiento-section') {
                        loadMantenimientos();
                    }
                } else {
                    sectionEl.classList.add('hidden');
                }
            });
        });
    });
}

// Cargar categorías para el select
function loadCategorias() {
    fetch('api_admin_categorias.php')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('categoria');
                select.innerHTML = '<option value="">Seleccionar categoría...</option>';
                data.categorias.forEach(cat => {
                    select.innerHTML += `<option value="${cat.id_categoria}">${cat.nombre}</option>`;
                });
            }
        })
        .catch(err => {
            console.error('Error al cargar categorías:', err);
            document.getElementById('categoria').innerHTML = '<option value="">Error al cargar categorías</option>';
        });
}

// Cargar productos
function loadProductos(filterEstado = 'todos') {
    fetch(`api_admin_productos.php?action=list&estado=${filterEstado}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderProductos(data.productos);
            } else {
                document.getElementById('product-list').innerHTML = 
                    `<div class="text-center py-8 text-red-500">${data.message || 'Error al cargar productos'}</div>`;
            }
        })
        .catch(err => {
            console.error('Error al cargar productos:', err);
            document.getElementById('product-list').innerHTML = 
                '<div class="text-center py-8 text-red-500">Error al cargar productos</div>';
        });
}

// Renderizar productos
function renderProductos(productos) {
    const list = document.getElementById('product-list');
    if (!productos || productos.length === 0) {
        list.innerHTML = '<div class="text-center py-8 text-gray-500">No hay productos disponibles</div>';
        return;
    }
    
    list.innerHTML = productos.map(producto => `
        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-gray-900">${escapeHtml(producto.nombre)}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold ${
                            producto.estado === 'activo' 
                                ? 'bg-green-100 text-green-800' 
                                : 'bg-red-100 text-red-800'
                        }">
                            ${producto.estado === 'activo' ? 'Activo' : 'Inactivo'}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">${escapeHtml(producto.descripcion || 'Sin descripción')}</p>
                    <div class="flex gap-4 text-sm">
                        <span class="text-gray-700"><strong>Categoría:</strong> ${escapeHtml(producto.categoria_nombre || 'Sin categoría')}</span>
                        <span class="text-gray-700"><strong>Precio:</strong> $${parseFloat(producto.precio).toFixed(2)}</span>
                        <span class="text-gray-700"><strong>Stock:</strong> ${producto.stock}</span>
                    </div>
                </div>
                <div class="flex gap-2 ml-4">
                    <button onclick="editProducto(${producto.id_producto})" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        Editar
                    </button>
                    <button onclick="deleteProducto(${producto.id_producto})" 
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold">
                        ${producto.estado === 'activo' ? 'Desactivar' : 'Activar'}
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// Configurar formulario de producto
function setupProductForm() {
    const form = document.getElementById('product-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        saveProducto();
    });
    
    document.getElementById('cancel-edit').addEventListener('click', function() {
        resetForm();
    });
}

// Guardar producto
function saveProducto() {
    const form = document.getElementById('product-form');
    const formData = new FormData(form);
    const productId = document.getElementById('product-id').value;
    const action = productId ? 'update' : 'create';
    
    formData.append('action', action);
    if (productId) {
        formData.append('id', productId);
    }
    
    fetch('api_admin_productos.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Producto guardado correctamente');
            resetForm();
            loadProductos(document.getElementById('filter-estado').value);
        } else {
            alert(data.message || 'Error al guardar el producto');
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error al guardar el producto');
    });
}

// Editar producto
function editProducto(id) {
    fetch(`api_admin_productos.php?action=get&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.producto) {
                const p = data.producto;
                document.getElementById('product-id').value = p.id_producto;
                document.getElementById('nombre').value = p.nombre || '';
                document.getElementById('descripcion').value = p.descripcion || '';
                document.getElementById('precio').value = p.precio || '';
                document.getElementById('stock').value = p.stock || '';
                document.getElementById('stock_minimo').value = p.stock_minimo || '5';
                document.getElementById('imagen').value = p.imagen || '';
                document.getElementById('estado').value = p.estado || 'activo';
                document.getElementById('categoria').value = p.id_categoria || '';
                
                document.getElementById('form-title').textContent = 'Editar Producto';
                document.getElementById('submit-text').textContent = 'Actualizar Producto';
                document.getElementById('cancel-edit').classList.remove('hidden');
                
                document.getElementById('product-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                alert(data.message || 'Error al cargar el producto');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error al cargar el producto');
        });
}

// Eliminar/Desactivar producto
function deleteProducto(id) {
    if (!confirm('¿Estás seguro de que deseas cambiar el estado de este producto?')) {
        return;
    }
    
    fetch('api_admin_productos.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=toggle&id=${id}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Estado del producto actualizado');
            loadProductos(document.getElementById('filter-estado').value);
        } else {
            alert(data.message || 'Error al actualizar el producto');
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error al actualizar el producto');
    });
}

// Resetear formulario
function resetForm() {
    document.getElementById('product-form').reset();
    document.getElementById('product-id').value = '';
    document.getElementById('form-title').textContent = 'Agregar Nuevo Producto';
    document.getElementById('submit-text').textContent = 'Guardar Producto';
    document.getElementById('cancel-edit').classList.add('hidden');
}

// Configurar filtros
function setupFilters() {
    document.getElementById('filter-estado').addEventListener('change', function() {
        loadProductos(this.value);
    });
}

// Cargar usuarios
function loadUsuarios() {
    const search = document.getElementById('search-usuario').value;
    fetch(`api_admin_usuarios.php?action=list&search=${encodeURIComponent(search)}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderUsuarios(data.usuarios);
            } else {
                document.getElementById('user-list').innerHTML = 
                    `<div class="text-center py-8 text-red-500">${data.message || 'Error al cargar usuarios'}</div>`;
            }
        })
        .catch(err => {
            console.error('Error al cargar usuarios:', err);
            document.getElementById('user-list').innerHTML = 
                '<div class="text-center py-8 text-red-500">Error al cargar usuarios</div>';
        });
}

// Renderizar usuarios
function renderUsuarios(usuarios) {
    const list = document.getElementById('user-list');
    if (!usuarios || usuarios.length === 0) {
        list.innerHTML = '<div class="text-center py-8 text-gray-500">No hay usuarios disponibles</div>';
        return;
    }
    
    list.innerHTML = usuarios.map(usuario => `
        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg">
                        ${usuario.nombre ? usuario.nombre.charAt(0).toUpperCase() : 'U'}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">${escapeHtml((usuario.nombre || '') + ' ' + (usuario.apellido || ''))}</h3>
                        <p class="text-sm text-gray-600">${escapeHtml(usuario.email || 'Sin email')}</p>
                        <p class="text-sm text-gray-500">Tel: ${escapeHtml(usuario.telefono || 'No registrado')}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold ${
                            usuario.tipo_membresia === 'premium' 
                                ? 'bg-yellow-100 text-yellow-800' 
                                : usuario.tipo_membresia === 'basica'
                                ? 'bg-blue-100 text-blue-800'
                                : 'bg-gray-100 text-gray-800'
                        }">
                            ${usuario.tipo_membresia ? usuario.tipo_membresia.charAt(0).toUpperCase() + usuario.tipo_membresia.slice(1) : 'Sin membresía'}
                        </span>
                        <p class="text-xs text-gray-500 mt-1">${usuario.rol === 'admin' ? 'Administrador' : 'Usuario'}</p>
                    </div>
                    <button onclick="editUsuario(${usuario.id_usuario})" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        Editar
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// Configurar búsqueda de usuarios
document.getElementById('search-usuario')?.addEventListener('input', function() {
    clearTimeout(this.searchTimeout);
    this.searchTimeout = setTimeout(() => {
        loadUsuarios();
    }, 500);
});

// Editar usuario (placeholder)
function editUsuario(id) {
    alert('Funcionalidad de edición de usuario en desarrollo');
    // Aquí se puede implementar un modal o formulario para editar usuarios
}

// Cargar gráficas de ventas
function loadSalesCharts() {
    // Ventas por período
    fetch('api_admin_ventas.php?type=sales_by_period')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data) {
                const labels = data.data.map(d => d.period).reverse();
                const values = data.data.map(d => parseFloat(d.total || 0)).reverse();
                
                new Chart(document.getElementById('sales-chart'), {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ventas por mes',
                            data: values,
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: true }
                        }
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true }
                        }
                    }
                });
            }
        })
        .catch(err => console.error('Error al cargar ventas por período:', err));

    // Productos más vendidos
    fetch('api_admin_ventas.php?type=top_products')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data) {
                const labels = data.data.map(d => d.name);
                const values = data.data.map(d => parseInt(d.sold || 0));
                
                new Chart(document.getElementById('top-products-chart'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Más vendidos',
                            data: values,
                            backgroundColor: 'rgba(147, 51, 234, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        })
        .catch(err => console.error('Error al cargar productos más vendidos:', err));

    // Ingresos por categoría
    fetch('api_admin_ventas.php?type=revenue_by_category')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data) {
                const labels = data.data.map(d => d.category);
                const values = data.data.map(d => parseFloat(d.revenue || 0));
                
                new Chart(document.getElementById('revenue-category-chart'), {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ingresos por categoría',
                            data: values,
                            backgroundColor: [
                                'rgba(59, 130, 246, 0.8)',
                                'rgba(147, 51, 234, 0.8)',
                                'rgba(236, 72, 153, 0.8)',
                                'rgba(251, 146, 60, 0.8)',
                                'rgba(34, 197, 94, 0.8)',
                                'rgba(168, 85, 247, 0.8)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: true, position: 'right' }
                        }
                    }
                });
            }
        })
        .catch(err => console.error('Error al cargar ingresos por categoría:', err));
}

// Función auxiliar para escapar HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ========== FUNCIONES PARA REPORTES ==========
function generarReporte(tipo) {
    fetch(`api_admin_reportes.php?tipo=${tipo}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                mostrarReporte(data.reporte, tipo);
            } else {
                alert(data.message || 'Error al generar el reporte');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error al generar el reporte');
        });
}

function mostrarReporte(reporte, tipo) {
    const resultadoDiv = document.getElementById('reporte-resultado');
    const contenidoDiv = document.getElementById('reporte-contenido');
    const tituloDiv = document.getElementById('reporte-titulo');
    const fechaDiv = document.getElementById('reporte-fecha');
    
    // Títulos personalizados
    const titulos = {
        'general': 'Reporte General del Gimnasio',
        'ventas': 'Reporte de Ventas',
        'usuarios': 'Reporte de Usuarios',
        'inventario': 'Reporte de Inventario'
    };
    
    tituloDiv.textContent = titulos[tipo] || `Reporte ${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`;
    fechaDiv.textContent = `Generado el: ${new Date().toLocaleString('es-MX', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric', 
        hour: '2-digit', 
        minute: '2-digit' 
    })}`;
    
    let html = '';
    
    // Organizar datos por categorías
    const categorias = {
        'general': {
            'Estadísticas Generales': ['fecha_generacion', 'total_usuarios', 'usuarios_premium', 'usuarios_basica'],
            'Productos': ['total_productos', 'productos_activos', 'stock_total'],
            'Ventas': ['total_ventas', 'ingresos_totales', 'ingresos_hoy'],
            'Recursos': ['personal_activo', 'mantenimientos_pendientes']
        },
        'ventas': {
            'Ventas del Mes': ['ventas_mes_actual', 'ingresos_mes_actual'],
            'Productos Más Vendidos': ['productos_mas_vendidos']
        },
        'usuarios': {
            'Estadísticas de Usuarios': ['total_usuarios', 'nuevos_usuarios_hoy', 'nuevos_usuarios_mes'],
            'Distribución por Membresía': ['usuarios_por_membresia']
        },
        'inventario': {
            'Resumen de Inventario': ['total_productos', 'productos_activos', 'productos_bajo_stock', 'stock_total'],
            'Productos por Categoría': ['productos_por_categoria']
        }
    };
    
    const estructura = categorias[tipo] || {};
    
    // Renderizar por categorías
    for (const [categoria, campos] of Object.entries(estructura)) {
        // Iconos por categoría con colores - más pequeños
        const iconosCategoria = {
            'Estadísticas Generales': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>',
            'Productos': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#f59e0b" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>',
            'Ventas': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#10b981" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>',
            'Recursos': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#8b5cf6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>',
            'Ventas del Mes': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#10b981" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>',
            'Productos Más Vendidos': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#f59e0b" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>',
            'Estadísticas de Usuarios': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#8b5cf6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>',
            'Distribución por Membresía': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#ec4899" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>',
            'Resumen de Inventario': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#f59e0b" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>',
            'Productos por Categoría': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>',
            'Información Adicional': '<svg style="width: 12px; height: 12px;" fill="none" stroke="#6b7280" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
        };
        
        const icono = iconosCategoria[categoria] || '<svg style="width: 12px; height: 12px;" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>';
        
        html += `
            <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-200 shadow-sm">
                <h4 class="text-base font-bold text-gray-900 mb-3 pb-1.5 border-b border-gray-200 flex items-center gap-1.5">
                    ${icono}
                    ${categoria}
                </h4>
                <div class="grid grid-cols-1 gap-3">
        `;
        
        campos.forEach(campo => {
            if (reporte[campo] !== undefined) {
                const valor = reporte[campo];
                const nombre = campo.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                
                if (Array.isArray(valor) && valor.length > 0) {
                    // Si es un array, mostrar como tabla
                    html += `
                        <div class="col-span-1">
                            <div class="bg-white rounded-lg p-2 border border-gray-200">
                                <h5 class="font-semibold text-gray-700 mb-1.5 text-xs">${nombre}</h5>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-xs">
                                        <thead class="bg-gray-50">
                                            <tr>
                    `;
                    // Encabezados de tabla
                    Object.keys(valor[0]).forEach(key => {
                        html += `<th class="px-2 py-1 text-left font-semibold text-gray-700 text-xs">${key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</th>`;
                    });
                    html += `
                                            </tr>
                                        </thead>
                                        <tbody>
                    `;
                    valor.forEach(item => {
                        html += `<tr class="border-t border-gray-100">`;
                        Object.values(item).forEach(val => {
                            html += `<td class="px-2 py-1 text-gray-600 text-xs">${val}</td>`;
                        });
                        html += `</tr>`;
                    });
                    html += `
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    // Valor simple
                    const esNumero = typeof valor === 'number' || (!isNaN(valor) && valor !== '');
                    const colorClass = esNumero && parseFloat(valor) > 0 ? 'text-green-600' : 'text-gray-700';
                    const iconClass = esNumero && parseFloat(valor) > 0 ? 'text-green-500' : 'text-blue-500';
                    
                    const iconColor = esNumero && parseFloat(valor) > 0 ? '#10b981' : '#3b82f6';
                    html += `
                        <div class="stat-card">
                            <div class="stat-content">
                                <svg style="width: 10px; height: 10px; flex-shrink: 0;" fill="none" stroke="${iconColor}" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <h5 class="font-semibold text-gray-700 text-xs">${nombre}</h5>
                            </div>
                            <div class="stat-value-wrapper">
                                <p class="text-lg font-bold ${colorClass}">${typeof valor === 'object' ? JSON.stringify(valor) : valor}</p>
                            </div>
                        </div>
                    `;
                }
            }
        });
        
        html += `
                </div>
            </div>
        `;
    }
    
    // Mostrar campos que no están en la estructura
    const camposMostrados = Object.values(estructura).flat();
    const camposRestantes = Object.keys(reporte).filter(key => !camposMostrados.includes(key));
    
    if (camposRestantes.length > 0) {
        html += `
            <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-6 border border-gray-200 shadow-sm">
                <h4 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-200">Información Adicional</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        `;
        camposRestantes.forEach(campo => {
            const valor = reporte[campo];
            const nombre = campo.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            html += `
                <div class="bg-white rounded-lg p-3 border border-gray-200">
                    <h5 class="font-semibold text-gray-700 mb-1 text-xs">${nombre}</h5>
                    <p class="text-gray-600 text-sm">${typeof valor === 'object' ? JSON.stringify(valor, null, 2) : valor}</p>
                </div>
            `;
        });
        html += `</div></div>`;
    }
    
    contenidoDiv.innerHTML = html;
    resultadoDiv.classList.remove('hidden');
    resultadoDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function imprimirReporte() {
    const titulo = document.getElementById('reporte-titulo').textContent;
    const fecha = document.getElementById('reporte-fecha').textContent;
    const contenido = document.getElementById('reporte-contenido').innerHTML;
    
    // Crear una nueva ventana solo para imprimir
    const ventanaImpresion = window.open('', '_blank', 'width=800,height=600');
    
    ventanaImpresion.document.write(`
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>${titulo} - Gym Serra</title>
            <style>
                @media print {
                    @page {
                        margin: 1.5cm;
                        size: A4;
                    }
                    body {
                        margin: 0;
                        padding: 0;
                    }
                    .no-print {
                        display: none !important;
                    }
                }
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    padding: 15px;
                    background: #ffffff;
                    color: #1f2937;
                    line-height: 1.4;
                    font-size: 12px;
                }
                .header {
                    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
                    color: white;
                    padding: 15px 20px;
                    border-radius: 8px;
                    margin-bottom: 15px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .header h1 {
                    margin: 0 0 5px 0;
                    font-size: 20px;
                    font-weight: bold;
                }
                .header p {
                    margin: 0;
                    opacity: 0.95;
                    font-size: 11px;
                }
                .section {
                    background: #ffffff;
                    border: 1px solid #e5e7eb;
                    border-radius: 8px;
                    padding: 12px 15px;
                    margin-bottom: 12px;
                    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
                    page-break-inside: avoid;
                }
                .section h4 {
                    color: #1f2937;
                    font-size: 14px;
                    font-weight: bold;
                    margin: 0 0 10px 0;
                    padding-bottom: 6px;
                    border-bottom: 1px solid #e5e7eb;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                }
                .section h4 svg {
                    width: 12px;
                    height: 12px;
                    flex-shrink: 0;
                }
                .section h4 svg path {
                    stroke: inherit;
                }
                .grid {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 6px;
                    margin-top: 6px;
                }
                .stat-card {
                    background: #f9fafb;
                    border: 1px solid #e5e7eb;
                    border-radius: 6px;
                    padding: 8px 10px;
                    transition: all 0.2s;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                }
                .stat-card:hover {
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .stat-content {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    flex: 1;
                }
                .stat-value-wrapper {
                    text-align: right;
                }
                .stat-header {
                    display: flex;
                    align-items: center;
                    gap: 4px;
                    margin-bottom: 6px;
                }
                .stat-header svg {
                    width: 10px;
                    height: 10px;
                    flex-shrink: 0;
                }
                .stat-header svg path {
                    stroke: inherit;
                }
                .stat-label {
                    font-size: 11px;
                    color: #6b7280;
                    font-weight: 500;
                    margin: 0;
                }
                .stat-value {
                    font-size: 18px;
                    font-weight: bold;
                    color: #1f2937;
                    margin: 0;
                }
                .stat-value.text-green-600 {
                    color: #059669;
                }
                .stat-value.text-gray-700 {
                    color: #374151;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 6px;
                    background: white;
                    border-radius: 4px;
                    overflow: hidden;
                    font-size: 10px;
                }
                thead {
                    background: #f3f4f6;
                }
                th {
                    padding: 4px 6px;
                    text-align: left;
                    font-weight: 600;
                    color: #374151;
                    font-size: 9px;
                    text-transform: uppercase;
                    letter-spacing: 0.2px;
                    border-bottom: 1px solid #e5e7eb;
                }
                td {
                    padding: 4px 6px;
                    border-bottom: 1px solid #f3f4f6;
                    color: #4b5563;
                    font-size: 10px;
                }
                tbody tr:hover {
                    background: #f9fafb;
                }
                tbody tr:last-child td {
                    border-bottom: none;
                }
                .footer {
                    margin-top: 15px;
                    padding-top: 10px;
                    border-top: 1px solid #e5e7eb;
                    text-align: center;
                    color: #6b7280;
                    font-size: 9px;
                }
                @media print {
                    @page {
                        margin: 0.8cm;
                        size: A4;
                    }
                    body {
                        padding: 0;
                        font-size: 10px;
                    }
                    .header {
                        margin-bottom: 10px;
                        padding: 10px 15px;
                        page-break-after: avoid;
                    }
                    .header h1 {
                        font-size: 16px;
                    }
                    .header p {
                        font-size: 9px;
                    }
                    .section {
                        margin-bottom: 8px;
                        padding: 8px 10px;
                        page-break-inside: avoid;
                    }
                    .section h4 {
                        font-size: 12px;
                        margin-bottom: 6px;
                    }
                    .grid {
                        gap: 6px;
                    }
                    .stat-card {
                        padding: 6px;
                    }
                    .stat-value {
                        font-size: 14px;
                    }
                    .stat-card {
                        padding: 6px 8px;
                    }
                    .stat-content h5 {
                        font-size: 10px;
                    }
                    table {
                        page-break-inside: auto;
                        font-size: 8px;
                    }
                    th, td {
                        padding: 3px 5px;
                    }
                    th {
                        font-size: 8px;
                    }
                    td {
                        font-size: 9px;
                    }
                    tr {
                        page-break-inside: avoid;
                        page-break-after: auto;
                    }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>${titulo}</h1>
                <p>${fecha}</p>
            </div>
            ${contenido}
            <div class="footer">
                <p>Gym Serra - Sistema de Administración</p>
                <p>Este documento fue generado automáticamente</p>
            </div>
            <script>
                window.onload = function() {
                    window.print();
                };
            </script>
        </body>
        </html>
    `);
    
    ventanaImpresion.document.close();
}

function descargarReporte() {
    const titulo = document.getElementById('reporte-titulo').textContent;
    const fecha = document.getElementById('reporte-fecha').textContent;
    const contenido = document.getElementById('reporte-contenido').innerHTML;
    
    // Crear una nueva ventana solo para el PDF
    const ventanaPDF = window.open('', '_blank', 'width=800,height=600');
    
    ventanaPDF.document.write(`
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>${titulo} - Gym Serra</title>
            <style>
                @media print {
                    @page {
                        margin: 1.5cm;
                        size: A4;
                    }
                    body {
                        margin: 0;
                        padding: 0;
                    }
                }
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    padding: 15px;
                    background: #ffffff;
                    color: #1f2937;
                    line-height: 1.4;
                    font-size: 12px;
                }
                .header {
                    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
                    color: white;
                    padding: 15px 20px;
                    border-radius: 8px;
                    margin-bottom: 15px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .header h1 {
                    margin: 0 0 5px 0;
                    font-size: 20px;
                    font-weight: bold;
                }
                .header p {
                    margin: 0;
                    opacity: 0.95;
                    font-size: 11px;
                }
                .section {
                    background: #ffffff;
                    border: 1px solid #e5e7eb;
                    border-radius: 12px;
                    padding: 25px 30px;
                    margin-bottom: 25px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
                    page-break-inside: avoid;
                }
                .section h4 {
                    color: #1f2937;
                    font-size: 20px;
                    font-weight: bold;
                    margin: 0 0 20px 0;
                    padding-bottom: 12px;
                    border-bottom: 2px solid #e5e7eb;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }
                .section h4 svg {
                    width: 18px;
                    height: 18px;
                    flex-shrink: 0;
                }
                .section h4 svg path {
                    stroke: inherit;
                }
                .grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 15px;
                    margin-top: 15px;
                }
                .stat-card {
                    background: #f9fafb;
                    border: 1px solid #e5e7eb;
                    border-radius: 8px;
                    padding: 18px;
                }
                .stat-header {
                    display: flex;
                    align-items: center;
                    gap: 4px;
                    margin-bottom: 6px;
                }
                .stat-header svg {
                    width: 10px;
                    height: 10px;
                    flex-shrink: 0;
                }
                .stat-header svg path {
                    stroke: inherit;
                }
                .stat-label {
                    font-size: 11px;
                    color: #6b7280;
                    font-weight: 500;
                    margin: 0;
                }
                .stat-value {
                    font-size: 18px;
                    font-weight: bold;
                    color: #1f2937;
                    margin: 0;
                }
                .stat-value.text-green-600 {
                    color: #059669;
                }
                .stat-value.text-gray-700 {
                    color: #374151;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 6px;
                    background: white;
                    border-radius: 4px;
                    overflow: hidden;
                    font-size: 10px;
                }
                thead {
                    background: #f3f4f6;
                }
                th {
                    padding: 4px 6px;
                    text-align: left;
                    font-weight: 600;
                    color: #374151;
                    font-size: 9px;
                    text-transform: uppercase;
                    letter-spacing: 0.2px;
                    border-bottom: 1px solid #e5e7eb;
                }
                td {
                    padding: 4px 6px;
                    border-bottom: 1px solid #f3f4f6;
                    color: #4b5563;
                    font-size: 10px;
                }
                tbody tr:hover {
                    background: #f9fafb;
                }
                tbody tr:last-child td {
                    border-bottom: none;
                }
                .footer {
                    margin-top: 15px;
                    padding-top: 10px;
                    border-top: 1px solid #e5e7eb;
                    text-align: center;
                    color: #6b7280;
                    font-size: 9px;
                }
                @media print {
                    @page {
                        margin: 0.8cm;
                        size: A4;
                    }
                    body {
                        padding: 0;
                        font-size: 10px;
                    }
                    .header {
                        margin-bottom: 10px;
                        padding: 10px 15px;
                        page-break-after: avoid;
                    }
                    .header h1 {
                        font-size: 16px;
                    }
                    .header p {
                        font-size: 9px;
                    }
                    .section {
                        margin-bottom: 8px;
                        padding: 8px 10px;
                        page-break-inside: avoid;
                    }
                    .section h4 {
                        font-size: 12px;
                        margin-bottom: 6px;
                    }
                    .grid {
                        gap: 6px;
                    }
                    .stat-card {
                        padding: 6px;
                    }
                    .stat-value {
                        font-size: 14px;
                    }
                    .stat-card {
                        padding: 6px 8px;
                    }
                    .stat-content h5 {
                        font-size: 10px;
                    }
                    table {
                        page-break-inside: auto;
                        font-size: 8px;
                    }
                    th, td {
                        padding: 3px 5px;
                    }
                    th {
                        font-size: 8px;
                    }
                    td {
                        font-size: 9px;
                    }
                    tr {
                        page-break-inside: avoid;
                        page-break-after: auto;
                    }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>${titulo}</h1>
                <p>${fecha}</p>
            </div>
            ${contenido}
            <div class="footer">
                <p>Gym Serra - Sistema de Administración</p>
                <p>Este documento fue generado automáticamente</p>
            </div>
            <script>
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 250);
                };
            </script>
        </body>
        </html>
    `);
    
    ventanaPDF.document.close();
}

// ========== FUNCIONES PARA GESTIÓN DE PERSONAL ==========
function loadPersonal() {
    const search = document.getElementById('search-personal')?.value || '';
    fetch(`api_admin_personal.php?action=list&search=${encodeURIComponent(search)}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderPersonal(data.personal);
            } else {
                document.getElementById('personal-list').innerHTML = 
                    `<div class="text-center py-8 text-red-500">${data.message || 'Error al cargar personal'}</div>`;
            }
        })
        .catch(err => {
            console.error('Error al cargar personal:', err);
            document.getElementById('personal-list').innerHTML = 
                '<div class="text-center py-8 text-red-500">Error al cargar personal</div>';
        });
}

function renderPersonal(personal) {
    const list = document.getElementById('personal-list');
    if (!personal || personal.length === 0) {
        list.innerHTML = '<div class="text-center py-8 text-gray-500">No hay personal registrado</div>';
        return;
    }
    
    list.innerHTML = personal.map(p => `
        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg">
                        ${p.nombre ? p.nombre.charAt(0).toUpperCase() : 'P'}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">${escapeHtml((p.nombre || '') + ' ' + (p.apellido || ''))}</h3>
                        <p class="text-sm text-gray-600">${escapeHtml(p.cargo || 'Sin cargo')}</p>
                        <p class="text-sm text-gray-500">Tel: ${escapeHtml(p.telefono || 'No registrado')}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold ${
                        p.estado === 'activo' 
                            ? 'bg-green-100 text-green-800' 
                            : p.estado === 'vacaciones'
                            ? 'bg-yellow-100 text-yellow-800'
                            : 'bg-red-100 text-red-800'
                    }">
                        ${p.estado ? p.estado.charAt(0).toUpperCase() + p.estado.slice(1) : 'Sin estado'}
                    </span>
                    <button onclick="editPersonal(${p.id})" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        Editar
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

document.getElementById('search-personal')?.addEventListener('input', function() {
    clearTimeout(this.searchTimeout);
    this.searchTimeout = setTimeout(() => {
        loadPersonal();
    }, 500);
});

// Configurar formulario de personal
if (document.getElementById('personal-form')) {
    document.getElementById('personal-form').addEventListener('submit', function(e) {
        e.preventDefault();
        savePersonal();
    });
    
    document.getElementById('cancel-personal-edit')?.addEventListener('click', function() {
        resetPersonalForm();
    });
}

function savePersonal() {
    const form = document.getElementById('personal-form');
    const formData = new FormData(form);
    const personalId = document.getElementById('personal-id').value;
    const action = personalId ? 'update' : 'create';
    
    formData.append('action', action);
    if (personalId) {
        formData.append('id', personalId);
    }
    
    fetch('api_admin_personal.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Personal guardado correctamente');
            resetPersonalForm();
            loadPersonal();
        } else {
            alert(data.message || 'Error al guardar el personal');
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error al guardar el personal');
    });
}

function editPersonal(id) {
    fetch(`api_admin_personal.php?action=get&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.personal) {
                const p = data.personal;
                document.getElementById('personal-id').value = p.id;
                document.getElementById('personal-nombre').value = p.nombre || '';
                document.getElementById('personal-apellido').value = p.apellido || '';
                document.getElementById('personal-cargo').value = p.cargo || '';
                document.getElementById('personal-telefono').value = p.telefono || '';
                document.getElementById('personal-email').value = p.email || '';
                document.getElementById('personal-estado').value = p.estado || 'activo';
                
                document.getElementById('form-personal-title').textContent = 'Editar Personal';
                document.getElementById('submit-personal-text').textContent = 'Actualizar Personal';
                document.getElementById('cancel-personal-edit').classList.remove('hidden');
                
                document.getElementById('personal-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                alert(data.message || 'Error al cargar el personal');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error al cargar el personal');
        });
}

function resetPersonalForm() {
    document.getElementById('personal-form').reset();
    document.getElementById('personal-id').value = '';
    document.getElementById('form-personal-title').textContent = 'Agregar Nuevo Personal';
    document.getElementById('submit-personal-text').textContent = 'Guardar Personal';
    document.getElementById('cancel-personal-edit').classList.add('hidden');
}

// ========== FUNCIONES PARA MANTENIMIENTO ==========
function loadMantenimientos() {
    const estado = document.getElementById('filter-mantenimiento-estado')?.value || 'todos';
    fetch(`api_admin_mantenimiento.php?action=list&estado=${estado}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderMantenimientos(data.mantenimientos);
            } else {
                document.getElementById('mantenimiento-list').innerHTML = 
                    `<div class="text-center py-8 text-red-500">${data.message || 'Error al cargar mantenimientos'}</div>`;
            }
        })
        .catch(err => {
            console.error('Error al cargar mantenimientos:', err);
            document.getElementById('mantenimiento-list').innerHTML = 
                '<div class="text-center py-8 text-red-500">Error al cargar mantenimientos</div>';
        });
}

function renderMantenimientos(mantenimientos) {
    const list = document.getElementById('mantenimiento-list');
    if (!mantenimientos || mantenimientos.length === 0) {
        list.innerHTML = '<div class="text-center py-8 text-gray-500">No hay registros de mantenimiento</div>';
        return;
    }
    
    list.innerHTML = mantenimientos.map(m => `
        <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-gray-900">${escapeHtml(m.area || 'Sin área')}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold ${
                            m.estado === 'completado' 
                                ? 'bg-green-100 text-green-800' 
                                : m.estado === 'en_proceso'
                                ? 'bg-blue-100 text-blue-800'
                                : m.estado === 'cancelado'
                                ? 'bg-red-100 text-red-800'
                                : 'bg-yellow-100 text-yellow-800'
                        }">
                            ${m.estado ? m.estado.replace('_', ' ').charAt(0).toUpperCase() + m.estado.replace('_', ' ').slice(1) : 'Pendiente'}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">${escapeHtml(m.descripcion || 'Sin descripción')}</p>
                    <div class="flex gap-4 text-sm">
                        <span class="text-gray-700"><strong>Tipo:</strong> ${escapeHtml(m.tipo || 'N/A')}</span>
                        <span class="text-gray-700"><strong>Fecha:</strong> ${m.fecha_programada || 'N/A'}</span>
                    </div>
                </div>
                <div class="flex gap-2 ml-4">
                    <button onclick="editMantenimiento(${m.id})" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        Editar
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

document.getElementById('filter-mantenimiento-estado')?.addEventListener('change', function() {
    loadMantenimientos();
});

// Configurar formulario de mantenimiento
if (document.getElementById('mantenimiento-form')) {
    document.getElementById('mantenimiento-form').addEventListener('submit', function(e) {
        e.preventDefault();
        saveMantenimiento();
    });
    
    document.getElementById('cancel-mantenimiento-edit')?.addEventListener('click', function() {
        resetMantenimientoForm();
    });
}

function saveMantenimiento() {
    const form = document.getElementById('mantenimiento-form');
    const formData = new FormData(form);
    const mantenimientoId = document.getElementById('mantenimiento-id').value;
    const action = mantenimientoId ? 'update' : 'create';
    
    formData.append('action', action);
    if (mantenimientoId) {
        formData.append('id', mantenimientoId);
    }
    
    fetch('api_admin_mantenimiento.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message || 'Mantenimiento guardado correctamente');
            resetMantenimientoForm();
            loadMantenimientos();
        } else {
            alert(data.message || 'Error al guardar el mantenimiento');
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Error al guardar el mantenimiento');
    });
}

function editMantenimiento(id) {
    fetch(`api_admin_mantenimiento.php?action=get&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.success && data.mantenimiento) {
                const m = data.mantenimiento;
                document.getElementById('mantenimiento-id').value = m.id;
                document.getElementById('mantenimiento-area').value = m.area || '';
                document.getElementById('mantenimiento-tipo').value = m.tipo || '';
                document.getElementById('mantenimiento-descripcion').value = m.descripcion || '';
                document.getElementById('mantenimiento-fecha').value = m.fecha_programada || '';
                document.getElementById('mantenimiento-estado').value = m.estado || 'pendiente';
                
                document.getElementById('form-mantenimiento-title').textContent = 'Editar Mantenimiento';
                document.getElementById('submit-mantenimiento-text').textContent = 'Actualizar Mantenimiento';
                document.getElementById('cancel-mantenimiento-edit').classList.remove('hidden');
                
                document.getElementById('mantenimiento-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                alert(data.message || 'Error al cargar el mantenimiento');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error al cargar el mantenimiento');
        });
}

function resetMantenimientoForm() {
    document.getElementById('mantenimiento-form').reset();
    document.getElementById('mantenimiento-id').value = '';
    document.getElementById('form-mantenimiento-title').textContent = 'Registrar Mantenimiento';
    document.getElementById('submit-mantenimiento-text').textContent = 'Guardar Mantenimiento';
    document.getElementById('cancel-mantenimiento-edit').classList.add('hidden');
}

