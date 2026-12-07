<?php
include "koneksi.php";

$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';

if ($keyword !== '') {
    $query = "SELECT * FROM note WHERE nama LIKE '%$keyword%'";
} else {
    $query = "SELECT * FROM note";
}

$result = mysqli_query($koneksi, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
