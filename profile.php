<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$sessionUser = require_auth();
$pdo = get_pdo();

$stmt = $pdo->prepare('SELECT id_usuario, nombre, apellido, correo, telefono, fecha_registro, tipo_membresia FROM usuarios WHERE id_usuario = :id LIMIT 1');
$stmt->execute(['id' => $sessionUser['id_usuario']]);
$user = $stmt->fetch();

if (!$user) {
    send_error('No se encontró el perfil solicitado.', 404);
}

$appointmentsQuery = $pdo->prepare(
    'SELECT c.id_cita, c.fecha, c.hora, c.estado, d.nombre AS disciplina, e.nombre AS entrenador
     FROM citas c
     LEFT JOIN disciplinas d ON d.id_disciplina = c.id_disciplina
     LEFT JOIN entrenadores e ON e.id_entrenador = c.id_entrenador
     WHERE c.id_usuario = :id
     ORDER BY c.fecha DESC, c.hora DESC
     LIMIT 10'
);
$appointmentsQuery->execute(['id' => $user['id_usuario']]);
$citas = $appointmentsQuery->fetchAll() ?: [];

$purchasesQuery = $pdo->prepare(
    'SELECT id_compra, fecha, total
     FROM compras
     WHERE id_usuario = :id
     ORDER BY fecha DESC
     LIMIT 10'
);
$purchasesQuery->execute(['id' => $user['id_usuario']]);
$compras = $purchasesQuery->fetchAll() ?: [];

send_json([
    'user' => $user,
    'citas' => $citas,
    'compras' => $compras,
]);

