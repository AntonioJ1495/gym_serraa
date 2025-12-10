<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_error('Método no permitido.', 405);
}

$input = read_json_body();

$nombre = trim($input['nombre'] ?? '');
$apellido = trim($input['apellido'] ?? '');
$correo = strtolower(trim($input['correo'] ?? ''));
$password = $input['password'] ?? '';
$telefono = trim($input['telefono'] ?? '');
$membresia = $input['tipo_membresia'] ?? 'Basica';

$errors = [];

if ($nombre === '' || mb_strlen($nombre) < 2) {
    $errors['nombre'] = 'Ingresa un nombre válido.';
}

if ($apellido === '' || mb_strlen($apellido) < 2) {
    $errors['apellido'] = 'Ingresa un apellido válido.';
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errors['correo'] = 'Correo electrónico inválido.';
}

if (!is_string($password) || strlen($password) < 6) {
    $errors['password'] = 'La contraseña debe tener al menos 6 caracteres.';
}

$membresiaPermitidas = ['Basica', 'Premium', 'Elite'];
if (!in_array($membresia, $membresiaPermitidas, true)) {
    $membresia = 'Basica';
}

if ($errors) {
    send_error('Revisa la información proporcionada.', 422, ['fields' => $errors]);
}

$pdo = get_pdo();

$stmt = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE correo = :correo LIMIT 1');
$stmt->execute(['correo' => $correo]);
if ($stmt->fetch()) {
    send_error('El correo ya está registrado. Inicia sesión con tu cuenta.', 409, ['fields' => ['correo' => 'Correo ya registrado']]);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$insert = $pdo->prepare(
    'INSERT INTO usuarios (nombre, apellido, correo, contrasena, telefono, tipo_membresia)
     VALUES (:nombre, :apellido, :correo, :contrasena, :telefono, :tipo_membresia)'
);

$insert->execute([
    'nombre' => $nombre,
    'apellido' => $apellido,
    'correo' => $correo,
    'contrasena' => $hash,
    'telefono' => $telefono !== '' ? $telefono : null,
    'tipo_membresia' => $membresia,
]);

$userId = (int)$pdo->lastInsertId();

$query = $pdo->prepare('SELECT id_usuario, nombre, apellido, correo, telefono, fecha_registro, tipo_membresia FROM usuarios WHERE id_usuario = :id LIMIT 1');
$query->execute(['id' => $userId]);
$user = $query->fetch();

if (!$user) {
    send_error('No se pudo crear el usuario. Intenta nuevamente.', 500);
}

hydrate_session($user);

send_json([
    'message' => 'Registro exitoso. ¡Bienvenido a Gym Serra!',
    'user' => $user,
]);

