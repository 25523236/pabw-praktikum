<?php
require_once __DIR__ . '/mahasiswa_repo.php';
require_once __DIR__ . '/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    die("Akses ditolak (403).");
}

$id = $_POST['id'] ?? 0;
if ($id) {
    mhs_hapus($pdo, $id);
}

header("Location: index.php");
exit;