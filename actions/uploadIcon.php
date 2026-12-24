<?php

require_once __DIR__ . "/../config/koneksi.php";

header("content-Type: application/json");

// $userId = $_SESSION['user_id' ?? null];
$userId = 1;

if (!$userId) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit;
};

if (!isset($_FILES['icon'])) {
    echo json_encode([
        "success" => false,
        "message" => "File not valid / not found"
    ]);
    exit;
};

$file = $_FILES['icon'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "success" => false,
        "message" => "Upload failed"
    ]);
    exit;
};

$originalName = basename($file['name']);

$ext = strtolower(
    pathinfo($originalName, PATHINFO_EXTENSION)
);

if ($ext !== "svg") {
    echo json_encode([
        "success" => false,
        "message" => "only svg file is allowed"
    ]);
    exit;
};

if ($file['size'] > 1024 * 1024) {
    echo json_encode([
        "success" => false,
        "message" => "Maximum file size 1MB"
    ]);
    exit;
};

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if ($mime !== "image/svg+xml") {
    echo json_encode([
        "success" => false,
        "message" => "File is not valid svg type"
    ]);
    exit;
}

$fileName = bin2hex(random_bytes(16)) . '.svg';

$file_hash = hash_file("sha256", $file['tmp_name']);

$check = mysqli_prepare(
    $koneksi,
    "SELECT id FROM icons 
    WHERE file_hash = ?
    AND (user_id IS NULL OR user_id = ?)"
);

mysqli_stmt_bind_param($check, "si", $file_hash, $userId);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Icon is already added"
    ]);
    exit;
}

$name = pathinfo($originalName, PATHINFO_FILENAME);

$folder = __DIR__ . '/../img/icon/user/';

// Pastikan folder tersedia
if (!is_dir($folder)) {
    mkdir($folder, 0755, true);
}


if (!move_uploaded_file($file['tmp_name'], $folder . $fileName)) {
    echo json_encode([
        "success"  => false,
        "message" => "Failed saving file"
    ]);

    exit;
};

$query = "INSERT INTO icons (user_id, name, file_name, original_name, file_hash) VALUES ( ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    'issss',
    $userId,
    $name,
    $fileName,
    $originalName,
    $file_hash
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "message" => "Icon saving success",
        "id" => mysqli_insert_id($koneksi),
        "name" => $name,
        "file_name" => $fileName,
        "original_name" => $originalName
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Icon saving failed"
    ]);
}
