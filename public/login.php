<?php
require __DIR__ . '/../vendor/autoload.php';
use App\AuthApp;

// اتصال به دیتابیس
$pdo = new PDO("mysql:host=localhost;dbname=jwt_test", "root", "mamad.esi4030");
$auth = new AuthApp($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // بررسی یوزر در دیتابیس
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // ساخت JWT
        $token = $auth->generateToken(['user_id' => $user['id']]);
        echo "Login موفق! <br> Token: " . $token;
    } else {
        echo "نام کاربری یا رمز عبور اشتباه است.";
    }
}
