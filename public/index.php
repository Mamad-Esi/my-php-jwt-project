<?php

require __DIR__ . '/../vendor/autoload.php';

use App\AuthApp;

// اتصال به دیتابیس
$pdo = new PDO("mysql:host=localhost;dbname=jwt_test", "root", "mamad.esi4030");

$auth = new AuthApp($pdo);

// مثال ساخت توکن
$token = $auth->generateToken(['user_id' => 123]);
echo "JWT Token: " . $token . "\n";

// مثال اعتبارسنجی
$userData = $auth->validateToken($token);
print_r($userData);
