<?php
require_once __DIR__ . '/../utils/helpers.php';

function handle_students($method, $id, $pdo) {
    switch ($method) {
        // --------------------------
        // GET /students  or  /students/{id}
        // --------------------------
        case 'GET':
            if ($id) {
                $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
                $stmt->execute([$id]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$data) sendError("Student ID $id not found", 404);
                sendResponse($data, "Student ID $id");
            } else {
                $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                sendResponse($data, "All students");
            }
            break;

        // --------------------------
        // POST /students
        // --------------------------
        case 'POST':
            $input = getRequestData();
            $name   = $input['name'] ?? '';
            $age    = $input['age'] ?? '';
            $major  = $input['major'] ?? '';

            if (!$name || !$age || !$major) sendError('Missing required fields', 400);

            $stmt = $pdo->prepare("INSERT INTO students (name, age, major) VALUES (?, ?, ?)");
            $stmt->execute([$name, $age, $major]);
            sendResponse(['id' => $pdo->lastInsertId()], 'Student added');
            break;

        // --------------------------
        // PUT /students/{id}
        // --------------------------
        case 'PUT':
            if (!$id) sendError('Missing student ID', 400);
            $input = getRequestData();
            $name   = $input['name'] ?? null;
            $age    = $input['age'] ?? null;
            $major  = $input['major'] ?? null;

            $stmt = $pdo->prepare("UPDATE students SET name = ?, age = ?, major = ? WHERE id = ?");
            $stmt->execute([$name, $age, $major, $id]);
            sendResponse(['updated' => $stmt->rowCount()], "Student ID $id updated");
            break;

        // --------------------------
        // DELETE /students/{id}
        // --------------------------
        case 'DELETE':
            if (!$id) sendError('Missing student ID', 400);
            $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$id]);
            sendResponse(['deleted' => $stmt->rowCount()], "Student ID $id deleted");
            break;

        default:
            sendError('Unsupported method for /students', 405);
    }
}
