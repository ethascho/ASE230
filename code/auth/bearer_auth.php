<?php
require_once __DIR__ . '/../utils/helpers.php';

function getBearerToken() {
    $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (preg_match('/Bearer\s+(\S+)/', $hdr, $m)) return $m[1];

    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (isset($headers['Authorization']) && preg_match('/Bearer\s+(\S+)/', $headers['Authorization'], $m2)) {
            return $m2[1];
        }
    }

    return null;
}

function requireAuth($pdo) {
    $token = getBearerToken();
    if (!$token) sendError('Token missing', 401);

    $stmt = $pdo->prepare("SELECT id, username, role, created_at FROM users WHERE token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) sendError('Invalid or expired token', 401);

    return $user;
}
