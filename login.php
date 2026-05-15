<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $db_user = $stmt->fetch();

    if ($db_user && password_verify($pass, $db_user['password'])) {
        $_SESSION['user_id'] = $db_user['id'];
        $_SESSION['username'] = $db_user['username'];
        header("Location: dashboard.php");
    } else {
        echo "Invalid username or password.";
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>