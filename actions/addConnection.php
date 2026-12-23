<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/app.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input1 = (int) ($_POST['connectionSourceId'] ?? 0);
    $input2 = (int) ($_POST['connectionTargetId'] ?? 0);

    if ($input1 === $input2) {
        $_SESSION['pesan'] = ['tipe' => 'error', 'teks' => 'Source and Target cannot be same'];
        mysqli_close($koneksi);
        header("Location: " . BASE_URL . "/index.php");
        exit;
    }

    $source_id = min($input1, $input2);
    $target_id = max($input1, $input2);

    $stmtCek = mysqli_prepare($koneksi, "SELECT id FROM note_connections WHERE source_id = ? AND target_id = ?");
    mysqli_stmt_bind_param($stmtCek, "ii", $source_id, $target_id);
    mysqli_stmt_execute($stmtCek);
    mysqli_stmt_store_result($stmtCek);

    if (mysqli_stmt_num_rows($stmtCek) > 0) {
        $_SESSION['pesan'] = ["tipe" => "error", "teks" => "This connection already added"];
        header("Location: " . BASE_URL . "/index.php");
        exit;
    } else {

        $stmtInsert = mysqli_prepare($koneksi, "INSERT INTO note_connections (source_id, target_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmtInsert, "ii", $source_id, $target_id);

        if (mysqli_stmt_execute($stmtInsert)) {
            mysqli_stmt_close($stmtInsert);
            mysqli_stmt_close($stmtCek);
            mysqli_close($koneksi);

            header("Location: " . BASE_URL . "/index.php");
            exit;
        } else {
            echo "Gagal menyimpan data : " . mysqli_errno($koneksi);
        }
        mysqli_stmt_close($stmtInsert);
    }

    mysqli_stmt_close($stmtCek);
    mysqli_close($koneksi);
}
