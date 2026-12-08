<?php
require_once "auth.php";
require_once "users.php";

if (!empty($_SESSION["user"])) {
    header("Location: dasbor.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";
    if (!csrf_valid($token)) {
        http_response_code(403);
        exit("403 Forbidden: Token CSRF tidak valid.");
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (isset($users[$username]) && password_verify($password, $users[$username])) {
        session_regenerate_id(true);
        $_SESSION["user"] = $username;
        header("Location: dasbor.php");
        exit;
    } else {
        $error = "Username atau kata sandi salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - P24</title>
</head>
<body>
    <h2>Login Sistem</h2>

    <?php if ($error !== ""): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div>
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </div><br>
        <div>
            <label>Kata Sandi:</label><br>
            <input type="password" name="password" required>
        </div><br>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>