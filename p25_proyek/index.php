<?php
require_once 'db.php';
require_once 'helpers.php';
require_once 'csrf.php';
require_once 'paket_repo.php';

$daftar_paket = paket_semua($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Paket Langganan - Scholampia</title>
</head>
<body>
    <h2>Daftar Paket Langganan</h2>
    <p><a href="tambah.php">+ Tambah Paket Langganan</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Paket</th>
                <th>Durasi</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftar_paket as $p): ?>
            <tr>
                <td><?= e((string)$p['id_paket']) ?></td>
                <td><?= e($p['nama_paket']) ?></td>
                <td><?= e((string)$p['durasi_bulan']) ?> bulan</td>
                <td>Rp. <?= number_format((float)$p['harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="edit.php?id=<?= e((string)$p['id_paket']) ?>">Edit</a> |
                    <form action="hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus paket ini?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id_paket" value="<?= e((string)$p['id_paket']) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>