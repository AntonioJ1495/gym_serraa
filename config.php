<?php
/**
 * Configuración de la base de datos
 */
session_start();

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gym_acrobatico');

// Credenciales del administrador principal
define('ADMIN_EMAIL', 'admin@gymserra.mx');
define('ADMIN_FIRST_NAME', 'Super');
define('ADMIN_LAST_NAME', 'Administrador');
define('ADMIN_PHONE', '5512340000');
define('ADMIN_DEFAULT_PASSWORD', 'SerraAdmin#2025');

// Crear conexión
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Obtener información del usuario logueado
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id_usuario, nombre, apellido, correo, telefono, tipo_membresia, fecha_registro FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    
    return $user;
}

/**
 * Determina si el usuario proporcionado (o el usuario en sesión) es administrador
 */
function isAdminUser($userData = null) {
    if ($userData === null) {
        $userData = getCurrentUser();
    } elseif (is_int($userData) || ctype_digit((string)$userData)) {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT correo, tipo_membresia FROM usuarios WHERE id_usuario = ?");
        $userId = (int)$userData;
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
    }

    if (!$userData) {
        return false;
    }

    $correo = $userData['correo'] ?? '';
    $membresia = $userData['tipo_membresia'] ?? '';

    if (!empty($correo) && strcasecmp($correo, ADMIN_EMAIL) === 0) {
        return true;
    }

    return strcasecmp($membresia, 'Admin') === 0;
}

/**
 * Crea el usuario administrador predeterminado si no existe
 */
function ensureDefaultAdmin() {
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1");
    $adminEmail = ADMIN_EMAIL;
    $stmt->bind_param("s", $adminEmail);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $stmt->close();
        $hash = password_hash(ADMIN_DEFAULT_PASSWORD, PASSWORD_DEFAULT);
        $tipo = 'Admin';
        $nombreAdmin = ADMIN_FIRST_NAME;
        $apellidoAdmin = ADMIN_LAST_NAME;
        $telefonoAdmin = ADMIN_PHONE;
        $correoAdmin = ADMIN_EMAIL;
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, correo, contrasena, telefono, tipo_membresia) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nombreAdmin, $apellidoAdmin, $correoAdmin, $hash, $telefonoAdmin, $tipo);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt->close();
    }

    $conn->close();
}

// Garantizar que el administrador exista siempre
ensureDefaultAdmin();
?>


