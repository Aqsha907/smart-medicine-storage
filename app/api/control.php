<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

// Validasi mode
if (
    !isset($data["mode"]) ||
    !in_array($data["mode"], ["automatic", "manual"], true)
) {
    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Mode tidak valid"
    ]);

    exit;
}

$mode = $data["mode"];

try {

    // Mengambil status kipas saat ini
    $stmt = $pdo->query(
        "SELECT fan_status
         FROM fan_control
         WHERE id = 1"
    );

    $current = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$current) {
        throw new Exception("Konfigurasi kipas tidak ditemukan");
    }

    $fanStatus = (int) $current["fan_status"];

    if ($mode === "automatic") {

        // Default OFF ketika masuk mode Automatic
        $fanStatus = 0;

        // Mengambil kelembapan sensor terbaru
        $stmt = $pdo->query(
            "SELECT humidity
             FROM sensor_data
             ORDER BY id DESC
             LIMIT 1"
        );

        $sensor = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($sensor) {

            $humidity = (float) $sensor["humidity"];

            if ($humidity >= 65) {
                $fanStatus = 1;
            } else {
                // RH <= 60 atau berada di zona 60-65%
                $fanStatus = 0;
            }
        }

    } elseif ($mode === "manual") {

        // Status kipas hanya dapat diubah pada mode Manual
        if (isset($data["fan_status"])) {

            $newStatus = filter_var(
                $data["fan_status"],
                FILTER_VALIDATE_INT
            );

            if ($newStatus === false || !in_array($newStatus, [0, 1], true)) {
                http_response_code(400);

                echo json_encode([
                    "status" => "error",
                    "message" => "Status kipas tidak valid"
                ]);

                exit;
            }

            $fanStatus = $newStatus;
        }
    }

    // Memperbarui mode dan status kipas
    $stmt = $pdo->prepare(
        "UPDATE fan_control
         SET mode = :mode,
             fan_status = :fan_status
         WHERE id = 1"
    );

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

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

?>
