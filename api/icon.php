<?php
require_once __DIR__ . "/../config/koneksi.php";

$userId = 1;

$query = mysqli_prepare(
    $koneksi,
    "SELECT id, name, user_id, file_name, original_name
     FROM icons
     WHERE user_id IS NULL OR user_id = ?"
);

mysqli_stmt_bind_param($query, "i", $userId);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);

$icons = [];

while ($row = mysqli_fetch_assoc($result)) {
    $folder = $row['user_id'] === null ? "default" : "user";

    $icons[] = [
        "id" => $row["id"],
        "name" => $row["name"],
        "original_name" => $row["original_name"],
        "path" => "../img/icon/{$folder}/" . $row["file_name"]
    ];
}

header("Content-Type: application/json");
echo json_encode($icons);
