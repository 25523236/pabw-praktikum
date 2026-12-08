<?php
require_once "helpers.php";

$nama = "";
$email = "";
$pesan = "";
$errors = [];
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = trim($_POST["pesan"] ?? "");

    if ($nama === "") {
        $errors["nama"] = "Nama tidak boleh kosong.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format email tidak valid.";
    }

    if (empty($errors)) {
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak - P24</title>
    <style>
        .error { color: red; font-size: 0.9em; margin-left: 8px; }
        .sukses { background: #e6ffed; border: 1px solid #2ea44f; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Form Kontak</h2>

    <?php if ($sukses): ?>
        <div class="sukses">
            <strong>Pesan berhasil dikirim!</strong><br>
            Nama: <?= e($nama) ?><br>
            Email: <?= e($email) ?><br>
            Pesan: <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="<?= e($nama) ?>">
            <?php if (isset($errors["nama"])): ?>
                <span class="error"><?= e($errors["nama"]) ?></span>
            <?php endif; ?>
        </div>
        <div>
            <label>Email:</label><br>
            <input type="text" name="email" value="<?= e($email) ?>">
            <?php if (isset($errors["email"])): ?>
                <span class="error"><?= e($errors["email"]) ?></span>
            <?php endif; ?>
        </div>
        <div>
            <label>Pesan:</label><br>
            <textarea name="pesan" rows="4" cols="40"><?= e($pesan) ?></textarea>
        </div>
        <button type="submit">Kirim</button>
    </form>
</body>
</html>