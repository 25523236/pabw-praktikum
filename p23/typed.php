<?php
declare(strict_types=1);

function luasPersegiPanjang(float $p, float $l): float {
    return $p * $l;
}

// 1. Panggilan dengan angka (berhasil)
echo "Luas (angka): " . luasPersegiPanjang(5.0, 4.0) . "<br>";
// 2. Panggilan dengan teks "2 meter" (memicu galat TypeError)
echo luasPersegiPanjang("2 meter", 4.0);