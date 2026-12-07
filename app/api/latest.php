<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$sql = "SELECT * FROM sensor_data
        ORDER BY id DESC
        LIMIT 1";

$stmt = $pdo->query($sql);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($data) {
    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => "empty",
        "message" => "Belum ada data sensor"
    ]);
}
