<?php
// cors.php

function get_config(string $key, $default = null) {
    $value = getenv($key);
    if ($value !== false) {
        return $value;
    }
    if (isset($_ENV[$key])) {
        return $_ENV[$key];
    }
    return $default;
}

$main_domain = get_config('MAIN_DOMAIN', 'http://localhost:3000');

$allowed_origins = [
    $main_domain,
    'capacitor://localhost',
    'file://',
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

$allowed = false;
foreach ($allowed_origins as $allowed_origin) {
    if (strcasecmp($origin, $allowed_origin) === 0) {
        $allowed = true;
        break;
    }
}

if ($allowed) {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
} else {
    // Opcional: bloquear acceso si origen no permitido
    // O puedes omitir enviar el header, lo que causa rechazo en CORS
    // header("Access-Control-Allow-Origin: $main_domain");
    // header("Access-Control-Allow-Credentials: true");
}

header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Max-Age: 86400");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

