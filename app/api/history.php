<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

// Mengambil 20 data sensor terbaru
$sql = "SELECT * FROM sensor_data
        ORDER BY id DESC
        LIMIT 20";

$stmt = $pdo->query($sql);

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "status" => "success",
    "total_data" => count($data),
    "data" => $data
]);