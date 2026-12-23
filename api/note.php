<?php
require_once __DIR__ . "/../config/koneksi.php";

// $userId = $_SESSION['userId' ?? null];
$userId = 1;

$sqlNotes = mysqli_query(
    $koneksi,
    "SELECT
        notes.id,
        notes.nama,
        notes.isi,
        notes.position_x,
        notes.position_y,
        notes.icon_id,
        notes.theme_id,
        icons.file_name AS icon_name,
        icons.user_id AS icon_user_id
    FROM notes
    LEFT JOIN icons ON notes.icon_id = icons.id
    WHERE notes.user_id = {$userId}"
);

$notes = [];

while ($row = mysqli_fetch_assoc($sqlNotes)) {
    if ($row['icon_name'] !== null) {

        $folder = $row['icon_user_id'] === null
            ? "default"
            : "user";

        $row['icon_path'] = "/note/img/icon/{$folder}/"
            . $row['icon_name'];
    }

    $notes[] = $row;
}

$defaultIcon = mysqli_query(
    $koneksi,
    "SELECT icons.user_id, icons.name, icons.file_name, icons.original_name
    FROM icons
    INNER JOIN user_settings ON icons.id = user_settings.default_icon_id
    WHERE user_settings.user_id = {$userId}"
);

$setting = mysqli_fetch_assoc($defaultIcon);

if ($setting) {
    $folder = $setting['user_id'] === null
        ? "default"
        : "user";

    $setting['path'] = "/note/img/icon/{$folder}/"
        . $setting['file_name'];
}

$defaultIcon = $setting;


header("Content-Type: application/json");

echo json_encode([
    "notes" => $notes,
    "defaultIcon" => $defaultIcon
]);
