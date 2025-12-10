<?php
/**
 * Archivo PHP que devuelve el estado del usuario en formato JSON
 * Se usa para cargar dinámicamente el estado de autenticación en principal.html
 */
require_once 'config.php';

header('Content-Type: application/json');

// Manejar errores de manera silenciosa para JSON
error_reporting(0);
ini_set('display_errors', 0);

$isLoggedIn = isLoggedIn();
$response = [
    'loggedIn' => $isLoggedIn,
    'user' => null
];

if ($isLoggedIn) {
    $user = getCurrentUser();
    if ($user) {
        $response['user'] = [
            'id' => $user['id_usuario'],
            'nombre' => $user['nombre'],
            'apellido' => $user['apellido'],
            'nombreCompleto' => $user['nombre'] . ' ' . $user['apellido'],
            'correo' => $user['correo'],
            'tipo_membresia' => $user['tipo_membresia'] ?? '',
            'isAdmin' => isAdminUser($user)
        ];
    }
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>


