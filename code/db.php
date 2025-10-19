<?php
// /code/db.php  (edit username/password for your XAMPP setup)
$servername = "127.0.0.1";
$username   = "root";   // XAMPP default
$password   = "";       // XAMPP default: empty
$dbname     = "restapi"; // match your actual database name

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Connection failed: " . htmlspecialchars($e->getMessage()));
}
