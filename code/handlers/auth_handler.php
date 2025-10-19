<?php
require_once __DIR__ . '/../utils/helpers.php';
require_once __DIR__ . '/../auth/Auth.php';
require_once __DIR__ . '/../auth/bearer_auth.php';

function handle_auth($method, $pdo, $sub = '') {
    if ($method === 'POST' && $sub === 'login') {
        $input = getRequestData();
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        $auth = new Auth($pdo);
        $token = $auth->login($username, $password);

        if (!$token) sendError('Invalid credentials', 401);
        sendResponse(['token' => $token], 'Login successful');
    }
    elseif ($method === 'GET' && $sub === 'profile') {
        $user = requireAuth($pdo);
        unset($user['password_hash']);
        sendResponse($user, 'Profile');
    }
    elseif ($method === 'POST' && $sub === 'logout') {
        $user = requireAuth($pdo);
        $stmt = $pdo->prepare("UPDATE users SET token = NULL WHERE id = ?");
        $stmt->execute([$user['id']]);
        sendResponse(null, 'Logged out successfully');
    }
    else {
        sendError('Unknown /auth endpoint', 404);
    }
}
