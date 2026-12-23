
<?php
require_once __DIR__ . "/../config/koneksi.php";

$userId = 1;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $icon = $data['icon'] ?? null;

    if (!$icon || !is_numeric($icon)) {
        http_response_code(400);
        echo "Ikon tidak valid";
        exit;
    }

    $query = "UPDATE user_settings SET default_icon_id = ? WHERE user_id = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ii", $icon, $userId);

    if (mysqli_stmt_execute($stmt)) {
        echo "Berhasil memperbarui ikon default";
    } else {
        http_response_code(500);
        echo "Gagal: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
}
