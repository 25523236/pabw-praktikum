<?php
require_once 'db.php';
require_once 'csrf.php';
require_once 'paket_repo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit('Akses ditolak (403).');
}

$id = (int)($_POST['id_paket'] ?? 0);
if ($id > 0) {
    paket_hapus($pdo, $id);
}

header('Location: index.php');
exit;