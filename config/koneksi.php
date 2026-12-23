<?php

$envFile = __DIR__ . "/../.env";

if (!file_exists($envFile)) {
    die("File .env tidak ditemukan.");
}

$env = parse_ini_file($envFile);

$host = $env['DB_HOST'];
$user = $env['DB_USER'];
$pass = $env['DB_PASS'];
$db   = $env['DB_NAME'];

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
