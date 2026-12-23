<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/app.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $isi = $_POST['isi'];

    $query = "INSERT INTO notes (nama, isi) VALUES ('$nama', '$isi')";

    if (mysqli_query($koneksi, $query)) {
        echo "Catatan berhasil ditambahkan";
        header("Location: " . BASE_URL . "/index.php");
    } else {
        echo "Gagal menyimpan data : " . mysqli_errno($koneksi);
    }

    mysqli_close($koneksi);
}
