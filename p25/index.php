<?php
require_once __DIR__ . '/mahasiswa_repo.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

$daftar_mhs = mhs_semua($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <p><a href="tambah.php">+ Tambah Mahasiswa</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftar_mhs)): ?>
                <tr><td colspan="6">Belum ada data mahasiswa.</td></tr>
            <?php else: ?>
                <?php foreach ($daftar_mhs as $mhs): ?>
                <tr>
                    <td><?= e($mhs['id']) ?></td>
                    <td><?= e($mhs['nama']) ?></td>
                    <td><?= e($mhs['nim']) ?></td>
                    <td><?= e($mhs['email']) ?></td>
                    <td><?= e($mhs['reg_date']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= e($mhs['id']) ?>">Edit</a> |
                        <form action="hapus.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= e($mhs['id']) ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>