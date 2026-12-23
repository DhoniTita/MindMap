<?php
require_once __DIR__ . "/../config/koneksi.php";

$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';

$query = "SELECT 
            nc.id AS connection_id,
            nc.source_id,
            nc.target_id,
            n1.position_x AS source_x,
            n1.position_y AS source_y,
            n2.position_x AS target_x,
            n2.position_y AS target_y
          FROM note_connections AS nc
          JOIN notes AS n1 ON nc.source_id = n1.id
          JOIN notes AS n2 ON nc.target_id = n2.id";

$result = mysqli_query($koneksi, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
