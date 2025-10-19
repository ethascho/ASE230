<?php
class Auth {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) return false;
        if (!password_verify($password, $user['password_hash'])) return false;

        $token = bin2hex(random_bytes(32));
        $up = $this->pdo->prepare("UPDATE users SET token = ? WHERE id = ?");
        $up->execute([$token, $user['id']]);

        return $token;
    }
}
