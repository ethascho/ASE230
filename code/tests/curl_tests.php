<?php
header('Content-Type: text/html');
echo "<pre>";
// /project1/code/tests/curl_tests.php

$base = "http://localhost/project1/code/index.php";
echo "=== Project 1 API cURL Tests ===\n\n";

function callAPI($method, $url, $data = null, $token = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $headers = ["Content-Type: application/json"];
    if ($token) $headers[] = "Authorization: Bearer $token";
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    } elseif ($method === 'PUT' || $method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $res = curl_exec($ch);
    if (curl_errno($ch)) {
        echo "Error: " . curl_error($ch) . "\n";
        return null;
    }
    curl_close($ch);
    return json_decode($res, true);
}

function printSection($title) {
    echo "\n\n=============================\n";
    echo strtoupper($title) . "\n";
    echo "=============================\n\n";
}

//  GET all students
printSection("1. GET /students");
$res = callAPI('GET', "$base/students");
print_r($res);

//  POST a new student
printSection("2. POST /students");
$newStudent = ["name" => "Curl Tester", "age" => 25, "major" => "Software"];
$res = callAPI('POST', "$base/students", $newStudent);
print_r($res);
$newID = $res['data']['id'] ?? null;

//  GET that new student
if ($newID) {
    printSection("3. GET /students/$newID");
    $res = callAPI('GET', "$base/students/$newID");
    print_r($res);
}

//  PUT (update) that student
if ($newID) {
    printSection("4. PUT /students/$newID");
    $updateData = ["name" => "Updated Curl", "age" => 26, "major" => "Physics"];
    $res = callAPI('PUT', "$base/students/$newID", $updateData);
    print_r($res);
}

//  DELETE that student
if ($newID) {
    printSection("5. DELETE /students/$newID");
    $res = callAPI('DELETE', "$base/students/$newID");
    print_r($res);
}

//  POST /auth/login
printSection("6. POST /auth/login");
$loginData = ["username" => "student", "password" => "pass123"];
$res = callAPI('POST', "$base/auth/login", $loginData);
print_r($res);
$token = $res['data']['token'] ?? null;

// GET /auth/profile (requires token)
if ($token) {
    printSection("7. GET /auth/profile");
    $res = callAPI('GET', "$base/auth/profile", null, $token);
    print_r($res);
}

printSection("✅ All tests complete.");
echo "</pre>";