<?php
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function validasi_paket(string $nama_paket, string $durasi_hari, string $harga): array {
    $errors = [];

    if (trim($nama_paket) === '') {
        $errors[] = 'Nama paket wajib diisi.';
    } elseif (mb_strlen($nama_paket) > 50) {
        $errors[] = 'Nama paket maksimal 50 karakter.';
    }

    if ($durasi_hari === '' || filter_var($durasi_hari, FILTER_VALIDATE_INT) === false || (int)$durasi_hari < 0) {
        $errors[] = 'Durasi hari harus berupa angka bulat minimal 0.';
    }

    if ($harga === '' || !is_numeric($harga) || (float)$harga < 0) {
        $errors[] = 'Harga harus berupa angka minimal 0.';
    }

    return $errors;
}