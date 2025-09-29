<?php
$pdo = new PDO("mysql:host=localhost;dbname=jwt_test", "root", "mamad.esi4030");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    if($stmt->execute([$username, $password])){
        echo "ثبت نام موفق!";
    } else {
        echo "خطا در ثبت نام!";
    }
}
?>
<form method="post">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Register</button>
</form>
