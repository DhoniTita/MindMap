<?php
require_once __DIR__ . "/../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $data = json_decode(file_get_contents('php://input'), true);

    $id = $data['id'];
    $x = $data['x'];
    $y = $data['y'];

    $query = "UPDATE notes SET position_x = ?, position_y = ? WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "iii", $x, $y, $id);

    echo "ID: " . $id;
    echo " | X: " . $x;
    echo " | Y: " . $y;

    if (mysqli_stmt_execute($stmt)) {
        echo "Berhasil. Baris berubah: " . mysqli_stmt_affected_rows($stmt);
    } else {
        echo "Gagal: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
}
