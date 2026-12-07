<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

// Menerima data JSON
$data = json_decode(file_get_contents("php://input"), true);

// Memeriksa kelengkapan data sensor
if (
    !isset($data["temperature"]) ||
    !isset($data["humidity"])
) {
    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Data sensor tidak lengkap"
    ]);

    exit;
}

$temperature = (float) $data["temperature"];
$humidity = (float) $data["humidity"];

// Memeriksa validitas data
if (
    !is_finite($temperature) ||
    !is_finite($humidity) ||
    $humidity < 0 ||
    $humidity > 100
) {
    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "message" => "Data sensor tidak valid"
    ]);

    exit;
}

try {

    // Mengambil konfigurasi kipas
    $stmt = $pdo->query(
        "SELECT mode, fan_status
         FROM fan_control
         WHERE id = 1"
    );

    $control = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$control) {
        throw new Exception("Konfigurasi kipas tidak ditemukan");
    }

    $mode = $control["mode"];
    $fanStatus = (int) $control["fan_status"];

    // Logika otomatis berdasarkan kelembapan
    if ($mode === "automatic") {

        if ($humidity >= 65) {
            $fanStatus = 1;
        } elseif ($humidity <= 60) {
            $fanStatus = 0;
        }

        // Memperbarui status kipas
        $stmt = $pdo->prepare(
            "UPDATE fan_control
             SET fan_status = :fan_status
             WHERE id = 1"
        );

        $stmt->execute([
            ":fan_status" => $fanStatus
        ]);
    }

    // Menyimpan data sensor
    $sql = "INSERT INTO sensor_data
            (temperature, humidity, fan_status)
            VALUES (:temperature, :humidity, :fan_status)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":temperature" => $temperature,
        ":humidity" => $humidity,
        ":fan_status" => $fanStatus
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Data sensor berhasil disimpan",
        "mode" => $mode,
        "humidity" => $humidity,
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
