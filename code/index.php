<?php
// /code/index.php  (Windows XAMPP-ready)
require_once __DIR__ . '/utils/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/handlers/student_handler.php';
require_once __DIR__ . '/handlers/auth_handler.php';

// Basic CORS + JSON header (adjust if needed)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Parse path, trimming off /index.php if present
// Parse URL path correctly under /project1/code/index.php/...
$rawPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// remove any subfolders like /project1 or /code
$path = str_replace(['/project1', '/code'], '', $rawPath);

// remove leading and trailing slashes
$path = trim($path, '/');

// remove index.php if present
if (strpos($path, 'index.php') === 0) {
    $path = trim(substr($path, strlen('index.php')), '/');
}

// split into parts
$parts = $path === '' ? [] : explode('/', $path);
$resource = $parts[0] ?? '';

$id = null;
$sub = null;

// Distinguish between ID (students/123) and subroutes (auth/login)
if ($resource === 'students') {
    $id = $parts[1] ?? null;
} elseif ($resource === 'auth') {
    $sub = $parts[1] ?? '';
}


try {
    switch ($resource) {
        case '':
            sendResponse(['name' => 'Project1 REST API', 'version' => '1.0'], 'Welcome');
            break;

        case 'students':
            handle_students($_SERVER['REQUEST_METHOD'], $id, $pdo);
            break;

        case 'auth':
            handle_auth($_SERVER['REQUEST_METHOD'], $pdo, $sub);
            break;

        default:
        sendError('Unknown endpoint: ' . $resource, 404);
    }

} 
catch (Throwable $e) {
    sendError($e->getMessage(), 500);
}
