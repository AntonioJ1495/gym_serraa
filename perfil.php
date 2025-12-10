<?php
require_once 'config.php';

// Si no está logueado, redirigir al login
if (!isLoggedIn()) {
    header('Location: login.php?redirect=perfil.php');
    exit;
}

$user = getCurrentUser();
$success = '';
$error = '';

// Procesar actualización de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $tipo_membresia = $_POST['tipo_membresia'] ?? '';
    
    if (empty($nombre) || empty($apellido)) {
        $error = 'El nombre y apellido son obligatorios.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, telefono = ?, tipo_membresia = ? WHERE id_usuario = ?");
        $stmt->bind_param("ssssi", $nombre, $apellido, $telefono, $tipo_membresia, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $success = 'Perfil actualizado correctamente.';
            $_SESSION['user_name'] = $nombre . ' ' . $apellido;
            $user = getCurrentUser(); // Recargar datos
        } else {
            $error = 'Error al actualizar el perfil.';
        }
        
        $stmt->close();
        $conn->close();
    }
}

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $contrasena_actual = $_POST['contrasena_actual'] ?? '';
    $contrasena_nueva = $_POST['contrasena_nueva'] ?? '';
    $contrasena_confirm = $_POST['contrasena_confirm'] ?? '';
    
    if (empty($contrasena_actual) || empty($contrasena_nueva) || empty($contrasena_confirm)) {
        $error = 'Por favor completa todos los campos.';
    } elseif (strlen($contrasena_nueva) < 6) {
        $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
    } elseif ($contrasena_nueva !== $contrasena_confirm) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT contrasena FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_data = $result->fetch_assoc();
        
        if (password_verify($contrasena_actual, $user_data['contrasena'])) {
            $contrasena_hash = password_hash($contrasena_nueva, PASSWORD_DEFAULT);
            $stmt->close();
            
            $stmt = $conn->prepare("UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?");
            $stmt->bind_param("si", $contrasena_hash, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                $success = 'Contraseña actualizada correctamente.';
            } else {
                $error = 'Error al actualizar la contraseña.';
            }
        } else {
            $error = 'La contraseña actual es incorrecta.';
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Gym Serra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        
        .profile-section {
            animation: fadeInUp 0.5s ease-out backwards;
        }
        .profile-section:nth-child(1) { animation-delay: 0.1s; }
        .profile-section:nth-child(2) { animation-delay: 0.2s; }
        .profile-section:nth-child(3) { animation-delay: 0.3s; }
        
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }
        
        .alert-message {
            animation: slideIn 0.4s ease-out;
        }
        
        .badge-membresia {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        .badge-basica {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: white;
        }
        .badge-premium {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            color: white;
        }
        .badge-elite {
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: white;
        }
        .badge-admin {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
        }
        
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        @media (max-width: 768px) {
            .profile-section {
                animation-delay: 0s !important;
            }
            .card-hover:hover {
                transform: none;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Navbar mejorado -->
    <nav class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="principal.html" class="flex items-center gap-2 group">
                    <img src="assets/logo-gym-serra.jpg" alt="Gym Serra" class="h-8 w-auto object-contain">
                    <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 group-hover:from-blue-700 group-hover:to-purple-700 transition-all">Gym Serra</span>
                </a>
                <div class="flex items-center gap-4">
                    <a href="principal.html" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Inicio</a>
                    <a href="tienda.php" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">Tienda</a>
                    <a href="logout.php" class="px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 font-medium transition-colors">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto py-8 px-4">
        <!-- Header del perfil -->
        <div class="mb-8 profile-section">
            <div class="flex items-center gap-4 mb-2">
                <div class="icon-wrapper">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Mi Perfil</h1>
                    <p class="text-gray-600 mt-1">Gestiona tu información personal y configuración</p>
                </div>
            </div>
        </div>
        
        <!-- Mensajes de alerta mejorados -->
        <?php if ($error): ?>
            <div class="alert-message bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg mb-6 shadow-sm flex items-start gap-3" role="alert">
                <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-semibold">Error</p>
                    <p class="text-sm"><?php echo htmlspecialchars($error); ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert-message bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-lg mb-6 shadow-sm flex items-start gap-3" role="alert">
                <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-semibold">¡Éxito!</p>
                    <p class="text-sm"><?php echo htmlspecialchars($success); ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="grid md:grid-cols-2 gap-6 lg:gap-8">
            <!-- Información del perfil -->
            <div class="profile-section bg-white rounded-2xl shadow-lg p-6 md:p-8 card-hover border border-gray-100">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                    <div class="icon-wrapper">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Información Personal</h2>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Nombre
                                    </span>
                                </label>
                                <input type="text" id="nombre" name="nombre" required
                                       class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                       value="<?php echo htmlspecialchars($user['nombre']); ?>">
                            </div>
                            
                            <div>
                                <label for="apellido" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Apellido
                                    </span>
                                </label>
                                <input type="text" id="apellido" name="apellido" required
                                       class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                       value="<?php echo htmlspecialchars($user['apellido']); ?>">
                            </div>
                        </div>
                        
                        <div>
                            <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    Correo electrónico
                                </span>
                            </label>
                            <input type="email" id="correo" disabled
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 text-gray-600 cursor-not-allowed"
                                   value="<?php echo htmlspecialchars($user['correo']); ?>">
                            <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                El correo no se puede modificar
                            </p>
                        </div>
                        
                        <div>
                            <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    Teléfono
                                </span>
                            </label>
                            <input type="tel" id="telefono" name="telefono"
                                   class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                   value="<?php echo htmlspecialchars($user['telefono'] ?? ''); ?>"
                                   placeholder="Ej: 55 1234 5678">
                        </div>
                        
                        <div>
                            <label for="tipo_membresia" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                    </svg>
                                    Tipo de membresía
                                </span>
                            </label>
                            <select id="tipo_membresia" name="tipo_membresia"
                                    class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white">
                                <option value="Basica" <?php echo ($user['tipo_membresia'] === 'Basica') ? 'selected' : ''; ?>>Básica</option>
                                <option value="Premium" <?php echo ($user['tipo_membresia'] === 'Premium') ? 'selected' : ''; ?>>Premium</option>
                                <option value="Elite" <?php echo ($user['tipo_membresia'] === 'Elite') ? 'selected' : ''; ?>>Elite</option>
                                <?php if (isAdminUser()): ?>
                                <option value="Admin" <?php echo ($user['tipo_membresia'] === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                <?php endif; ?>
                            </select>
                            <div class="mt-3">
                                <?php 
                                $membresia = $user['tipo_membresia'] ?? 'Basica';
                                $badgeClass = 'badge-basica';
                                if ($membresia === 'Premium') $badgeClass = 'badge-premium';
                                elseif ($membresia === 'Elite') $badgeClass = 'badge-elite';
                                elseif ($membresia === 'Admin') $badgeClass = 'badge-admin';
                                ?>
                                <span class="badge-membresia <?php echo $badgeClass; ?>">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <?php echo htmlspecialchars($membresia); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="font-medium">Fecha de registro:</span>
                                <span><?php echo date('d/m/Y', strtotime($user['fecha_registro'])); ?></span>
                            </div>
                        </div>
                        
                        <button type="submit" 
                                class="w-full mt-6 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-bold shadow-lg hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Actualizar perfil
                            </span>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Cambiar contraseña -->
            <div class="profile-section bg-white rounded-2xl shadow-lg p-6 md:p-8 card-hover border border-gray-100">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                    <div class="icon-wrapper" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Seguridad</h2>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="change_password" value="1">
                    
                    <div class="space-y-5">
                        <div>
                            <label for="contrasena_actual" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    Contraseña actual
                                </span>
                            </label>
                            <input type="password" id="contrasena_actual" name="contrasena_actual" required
                                   class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                   placeholder="Ingresa tu contraseña actual">
                        </div>
                        
                        <div>
                            <label for="contrasena_nueva" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Nueva contraseña
                                </span>
                            </label>
                            <input type="password" id="contrasena_nueva" name="contrasena_nueva" required
                                   class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                   placeholder="Mínimo 6 caracteres">
                            <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                La contraseña debe tener al menos 6 caracteres
                            </p>
                        </div>
                        
                        <div>
                            <label for="contrasena_confirm" class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Confirmar nueva contraseña
                                </span>
                            </label>
                            <input type="password" id="contrasena_confirm" name="contrasena_confirm" required
                                   class="form-input w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                   placeholder="Confirma tu nueva contraseña">
                        </div>
                        
                        <button type="submit" 
                                class="w-full mt-6 px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl font-bold shadow-lg hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Cambiar contraseña
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>


