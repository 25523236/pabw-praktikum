<?php
require_once __DIR__ . '/mahasiswa_repo.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

$id = $_GET['id'] ?? 0;
$mhs = mhs_cari($pdo, $id);

if (!$mhs) {
    http_response_code(404);
    die("Data tidak ditemukan (404).");
}

$errors = [];
$nama  = $mhs['nama'];
$nim   = $mhs['nim'];
$email = $mhs['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die("Akses ditolak: Token CSRF tidak valid (403).");
    }

    $nama  = $_POST['nama'] ?? '';
    $nim   = $_POST['nim'] ?? '';
    $email = $_POST['email'] ?? '';

    $errors = validasi_mhs($nama, $nim, $email);

    if (empty($errors)) {
        mhs_ubah($pdo, $id, $nama, $nim, $email);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    <?php if (!empty($errors)): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <p>
            <label>Nama:<br>
            <input type="text" name="nama" value="<?= e($nama) ?>"></label>
        </p>
        <p>
            <label>NIM (8 digit):<br>
            <input type="text" name="nim" value="<?= e($nim) ?>"></label>
        </p>
        <p>
            <label>Email:<br>
            <input type="text" name="email" value="<?= e($email) ?>"></label>
        </p>
        <button type="submit">Update</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>