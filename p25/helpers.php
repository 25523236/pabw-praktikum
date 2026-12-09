<?php
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

function validasi_mhs($nama, $nim, $email) {
    $errors = [];
    if (trim($nama) === '') {
        $errors[] = "Nama wajib diisi.";
    }
    if (!preg_match('/^\d{8}$/', trim($nim))) {
        $errors[] = "NIM harus 8 digit angka.";
    }
    if (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    return $errors;
}