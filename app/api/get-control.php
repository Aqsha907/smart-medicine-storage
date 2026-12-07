<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$sql = "SELECT * FROM fan_control WHERE id = 1";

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
        "message" => "Pengaturan kipas belum tersedia"
    ]);
}
