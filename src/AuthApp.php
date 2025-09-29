<?php

namespace App;

use PDO;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthApp {
    private PDO $pdo;
    private string $secret = "YOUR_SECRET_KEY";

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function generateToken(array $data): string {
        $payload = [
            "iss" => "localhost",
            "iat" => time(),
            "exp" => time() + 3600,
            "data" => $data
        ];
        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function validateToken(string $token): ?array {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            return (array)$decoded->data;
        } catch (\Exception $e) {
            return null;
        }
    }
}
