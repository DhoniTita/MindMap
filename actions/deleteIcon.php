
<?php
require_once __DIR__ . "/../config/koneksi.php";

header("Content-Type: application/json");

// Sementara masih menggunakan user dummy
$userId = 1;

// Ambil ID icon dari JSON
$data = json_decode(file_get_contents("php://input"), true);
$iconId = (int) ($data['icon'] ?? 0);

if ($iconId <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Icon ID not valid"
    ]);
    exit;
}

// Cari icon yang dimiliki user
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id, file_name
     FROM icons
     WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $iconId, $userId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$icon = mysqli_fetch_assoc($result);

if (!$icon) {
    echo json_encode([
        "success" => false,
        "message" => "Icon is not found, or not yours"
    ]);
    exit;
}

// Cek apakah icon sedang digunakan oleh note
$checkNotes = mysqli_prepare(
    $koneksi,
    "SELECT id FROM notes WHERE icon_id = ? LIMIT 1"
);

mysqli_stmt_bind_param($checkNotes, "i", $iconId);
mysqli_stmt_execute($checkNotes);

$usedByNote = mysqli_stmt_get_result($checkNotes);

if (mysqli_num_rows($usedByNote) > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Icons are still used by notes"
    ]);
    exit;
}

// Cek apakah icon menjadi default
$checkDefault = mysqli_prepare(
    $koneksi,
    "SELECT user_id FROM user_settings
     WHERE default_icon_id = ? LIMIT 1"
);

mysqli_stmt_bind_param($checkDefault, "i", $iconId);
mysqli_stmt_execute($checkDefault);

$usedAsDefault = mysqli_stmt_get_result($checkDefault);

if (mysqli_num_rows($usedAsDefault) > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Icon are still used by default theme"
    ]);
    exit;
}

// Hapus record database
$delete = mysqli_prepare(
    $koneksi,
    "DELETE FROM icons WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($delete, "ii", $iconId, $userId);

if (!mysqli_stmt_execute($delete) || mysqli_stmt_affected_rows($delete) !== 1) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to delete the icon from the database"
    ]);
    exit;
}

// Hapus file fisik
$filePath = __DIR__ . "/../img/icon/user/" . basename($icon['file_name']);

if (is_file($filePath) && !unlink($filePath)) {
    echo json_encode([
        "success" => true,
        "message" => "The icon data was deleted, but the physical file failed to be deleted"
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Icon success deleted."
]);
