<?php
require_once __DIR__ . '/db.php';

function mhs_semua(PDO $pdo) {
    $stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
    return $stmt->fetchAll();
}

function mhs_cari(PDO $pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function mhs_tambah(PDO $pdo, $nama, $nim, $email) {
    $stmt = $pdo->prepare("INSERT INTO mahasiswa (nama, nim, email) VALUES (?, ?, ?)");
    return $stmt->execute([trim($nama), trim($nim), trim($email)]);
}

function mhs_ubah(PDO $pdo, $id, $nama, $nim, $email) {
    $stmt = $pdo->prepare("UPDATE mahasiswa SET nama = ?, nim = ?, email = ? WHERE id = ?");
    return $stmt->execute([trim($nama), trim($nim), trim($email), $id]);
}

function mhs_hapus(PDO $pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
    return $stmt->execute([$id]);
}