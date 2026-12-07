<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (
    !isset($data["mode"]) ||
    !in_array($data["mode"], ["automatic", "manual"])
) {
    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Mode tidak valid"
    ]);
    exit;
}

$mode = $data["mode"];

$stmt = $pdo->query(
    "SELECT fan_status FROM fan_control WHERE id = 1"
);

$current = $stmt->fetch(PDO::FETCH_ASSOC);

$fanStatus = $current ? (int)$current["fan_status"] : 0;

// Status kipas hanya dapat diubah langsung dalam mode manual
if ($mode === "manual" && isset($data["fan_status"])) {
    $fanStatus = (int)$data["fan_status"];

    if (!in_array($fanStatus, [0, 1], true)) {
        http_response_code(400);

        echo json_encode([
            "status" => "error",
            "message" => "Status kipas tidak valid"
        ]);
        exit;
    }
}

// Ketika beralih ke automatic, pertahankan status terakhir.
// Pengendalian otomatis akan dilakukan oleh proses berikutnya.

$sql = "UPDATE fan_control
        SET mode = :mode, fan_status = :fan_status
        WHERE id = 1";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":mode" => $mode,
    ":fan_status" => $fanStatus
]);

echo json_encode([
    "status" => "success",
    "message" => "Pengaturan kipas berhasil diperbarui",
    "mode" => $mode,
    "fan_status" => $fanStatus
]);
