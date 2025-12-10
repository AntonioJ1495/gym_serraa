<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_error('Método no permitido.', 405);
}

$input = read_json_body();
$correo = strtolower(trim($input['correo'] ?? ''));
$password = $input['password'] ?? '';

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || !is_string($password)) {
    send_error('Credenciales inválidas.', 422);
}

$pdo = get_pdo();

$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE correo = :correo LIMIT 1');
$stmt->execute(['correo' => $correo]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['contrasena'])) {
    send_error('Correo o contraseña incorrectos.', 401);
}

hydrate_session($user);

unset($user['contrasena']);

send_json([
    'message' => 'Inicio de sesión correcto.',
    'user' => $user,
]);

