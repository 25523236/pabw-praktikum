<?php
function paket_semua(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM paket_langganan ORDER BY id_paket DESC");
    return $stmt->fetchAll();
}

function paket_cari(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM paket_langganan WHERE id_paket = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function paket_tambah(PDO $pdo, string $nama_paket, int $durasi_bulan, float $harga): bool {
    $sql = "INSERT INTO paket_langganan (nama_paket, durasi_bulan, harga) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nama_paket, $durasi_bulan, $harga]);
}

function paket_ubah(PDO $pdo, int $id, string $nama_paket, int $durasi_bulan, float $harga): bool {
    $sql = "UPDATE paket_langganan SET nama_paket = ?, durasi_bulan = ?, harga = ? WHERE id_paket = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nama_paket, $durasi_bulan, $harga, $id]);
}

function paket_hapus(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare("DELETE FROM paket_langganan WHERE id_paket = ?");
    return $stmt->execute([$id]);
}