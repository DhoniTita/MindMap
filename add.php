<?php
    include "koneksi.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $isi = $_POST['isi'];

        $query = "INSERT INTO note (nama, isi) VALUES ('$nama', '$isi')";

        if (mysqli_query($koneksi, $query)) {
            echo "Catatan berhasil ditambahkan";
            header("Location: index.php");
        } else {
            echo "Gagal menyimpan data : " . mysqli_errno($koneksi);
        }

        mysqli_close($koneksi);
    }
?>