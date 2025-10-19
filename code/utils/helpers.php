<?php
function sendResponse($data, $message = 'OK', $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data'    => $data,
        'count'   => is_array($data) ? count($data) : ($data !== null ? 1 : 0)
    ], JSON_PRETTY_PRINT);
}

function sendError($message, $code = 400, $data = null) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $message,
        'data'    => $data
    ], JSON_PRETTY_PRINT);
    exit;
}

function getRequestData() {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    return $json ?? [];
}
