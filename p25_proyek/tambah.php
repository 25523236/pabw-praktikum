<?php
require_once 'db.php';
require_once 'helpers.php';
require_once 'csrf.php';
require_once 'paket_repo.php';

$errors = [];
$nama_paket   = '';
$durasi_bulan = '';
$harga        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Akses ditolak (403).');
    }

    $nama_paket   = trim($_POST['nama_paket'] ?? '');
    $durasi_bulan = trim($_POST['durasi_bulan'] ?? '');
    $harga        = trim($_POST['harga'] ?? '');

    $errors = validasi_paket($nama_paket, $durasi_bulan, $harga);

    if (empty($errors)) {
        paket_tambah($pdo, $nama_paket, (int)$durasi_bulan, (float)$harga);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Paket Langganan</title>
</head>
<body>
    <h2>Tambah Paket Langganan</h2>

    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <p>
            <label>Nama Paket:<br>
            <input type="text" name="nama_paket" value="<?= e($nama_paket) ?>"></label>
        </p>
        <p>
            <label>Durasi (Bulan):<br>
            <input type="number" name="durasi_bulan" value="<?= e($durasi_bulan) ?>" placeholder="Contoh: 0, 1, 6, 12"></label>
        </p>
        <p>
            <label>Harga (Rp):<br>
            <input type="number" name="harga" value="<?= e($harga) ?>" placeholder="Contoh: 20000"></label>
        </p>
        <button type="submit">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>