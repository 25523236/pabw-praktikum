<?php
$nama = $_GET["nama"] ?? "tamu";
$namaAman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
echo "Halo, $namaAman!";