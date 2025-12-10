<?php
declare(strict_types=1);

// Configuración básica para los endpoints de autenticación

session_start();

header('Content-Type: application/json; charset=utf-8');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Credentials: true');
} else {
    header('Access-Control-Allow-Origin: *');
}
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$DB_CONFIG = [
    'host' => '127.0.0.1',
    'database' => 'gym_acrobatico',
    'user' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];

function get_pdo(): PDO
{
    static $pdo = null;
    global $DB_CONFIG;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $DB_CONFIG['host'],
        $DB_CONFIG['database'],
        $DB_CONFIG['charset']
    );

    try {
        $pdo = new PDO($dsn, $DB_CONFIG['user'], $DB_CONFIG['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        send_error('No se pudo conectar con la base de datos.', 500);
    }

    return $pdo;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input') ?: '';
    $data = json_decode($raw, true);

    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        send_error('Formato JSON inválido.', 400);
    }

    return is_array($data) ? $data : [];
}

function send_json(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function send_error(string $message, int $status = 400, array $extra = []): void
{
    $payload = array_merge(['error' => $message], $extra);
    send_json($payload, $status);
}

function require_auth(): array
{
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        send_error('No autenticado.', 401);
    }

    return $_SESSION['user'];
}

function hydrate_session(array $user): void
{
    unset($user['contrasena']);
    $_SESSION['user'] = $user;
}

