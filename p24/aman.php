<?php
require_once "helpers.php";

$q    = $_GET["q"] ?? "";
$pw   = $_GET["pw"] ?? "";
$hash = password_hash($pw, PASSWORD_DEFAULT);

echo "<p>Hasil pencarian: " . e($q) . "</p>";
echo "<p>Hash kata sandi: " . e($hash) . "</p>";
echo "<p>Hasil verifikasi: " . (password_verify($pw, $hash) ? "true (cocok)" : "false (tidak cocok)") . "</p>";