<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "db_note";

    $koneksi = mysqli_connect($host, $user, $password, $db);

    if(!$koneksi){
        die("Koneksi ke database gagal" . mysqli_connect_errno());
    }
?>