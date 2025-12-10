<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$authenticated = isset($_SESSION['user']) && is_array($_SESSION['user']);

if (!$authenticated) {
    send_json(['authenticated' => false]);
}

send_json([
    'authenticated' => true,
    'user' => $_SESSION['user'],
]);

