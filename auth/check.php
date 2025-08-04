<?php
// check.php

require_once __DIR__ . '/jwt_utils.php';

function check_auth(): ?int {
    // Obtener encabezados (compatible con Apache y otros servidores)
    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
    } else {
        // Alternativa para otros servidores
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (substr($key, 0, 5) === 'HTTP_') {
                $header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
                $headers[$header] = $value;
            }
        }
    }

    if (!isset($headers['Authorization'])) {
        return null;
    }

    $parts = explode(" ", $headers['Authorization'], 2);
    if (count($parts) !== 2) {
        return null;
    }
    list($type, $jwt) = $parts;

    if (strtolower($type) !== 'bearer' || empty($jwt)) {
        return null;
    }

    if (!is_jwt_valid($jwt)) {
        return null;
    }

    $user_id = get_user_id_from_jwt($jwt);
    if (!$user_id) {
        return null;
    }

    return $user_id;
}
