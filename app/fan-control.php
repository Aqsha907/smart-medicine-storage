<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fan Control - Smart Medicine Storage</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #101d36;
            color: white;
            padding: 30px 20px;
        }

        .brand {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 45px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            font-size: 11px;
            color: #8290a8;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .menu-item {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            color: #b9c5d8;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu-item:hover {
            background: #1d3154;
            color: white;
        }

        .menu-item.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .system-status {
            background: #dcfce7;
            color: #15803d;
            padding: 9px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card h2 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .description {
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }

        .fan-status {
            margin-top: 25px;
            text-align: center;
            padding: 25px;
            background: #f8fafc;
            border-radius: 12px;
        }

        .fan-icon {
            font-size: 55px;
            margin-bottom: 12px;
        }

        .fan-status h3 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .fan-status p {
            color: #64748b;
            font-size: 12px;
        }

        .status-on {
            color: #16a34a;
        }

        .status-off {
            color: #64748b;
        }

        .mode-buttons {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        button {
            border: none;
            border-radius: 8px;
            padding: 12px 16px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .mode-btn {
            flex: 1;
            background: #f1f5f9;
            color: #64748b;
        }

        .mode-btn.active {
            background: #2563eb;
            color: white;
        }

        .manual-btn {
            width: 100%;
            margin-top: 20px;
            background: #2563eb;
            color: white;
        }

        button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .thresholds {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 25px;
        }

        .threshold-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
        }

        .threshold-box h3 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .threshold-box p {
            font-size: 12px;
            color: #64748b;
        }

        .humidity-value {
            font-size: 30px;
            font-weight: 700;
            margin-top: 20px;
        }

        .humidity-label {
            color: #64748b;
            font-size: 12px;
        }

        .notice {
            margin-top: 20px;
            padding: 13px;
            background: #eff6ff;
            border-radius: 8px;
            color: #1d4ed8;
            font-size: 12px;
            line-height: 1.6;
        }

        .wide {
            grid-column: span 2;
        }

        @media (max-width: 850px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .wide {
                grid-column: span 1;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">SMART <span>MEDICINE</span></div>

    <div class="menu-title">MAIN MENU</div>

    <a href="dashboard.php" class="menu-item">
        ▦ &nbsp; Dashboard
    </a>

    <a href="monitoring.php" class="menu-item">
        ◷ &nbsp; Sensor Monitoring
    </a>

    <a href="fan-control.php" class="menu-item active">
        ◉ &nbsp; Fan Control
    </a>
</aside>

<main class="main">

    <div class="header">
        <div>
            <h1>Fan Control</h1>
            <p>Pengaturan sistem kipas penyimpanan obat.</p>
        </div>

        <div class="system-status">● System Online</div>
    </div>

    <div class="grid">

        <section class="card">
            <h2>Fan Status</h2>
            <p class="description">
                Kondisi kipas berdasarkan mode pengoperasian.
            </p>

            <div class="fan-status">
                <div class="fan-icon">🌀</div>

                <h3 id="fan-state" class="status-off">FAN OFF</h3>

                <p id="fan-description">
                    Kipas sedang tidak aktif.
                </p>
            </div>

            <button
                class="manual-btn"
                id="manual-toggle"
                onclick="toggleFan()"
                disabled
            >
                Turn Fan ON
            </button>
        </section>

        <section class="card">
            <h2>Operating Mode</h2>
            <p class="description">
                Pilih metode pengoperasian kipas.
            </p>

            <div class="mode-buttons">
                <button
                    class="mode-btn active"
                    id="auto-btn"
                    onclick="setMode('automatic')"
                >
                    Automatic
                </button>

                <button
                    class="mode-btn"
                    id="manual-btn"
                    onclick="setMode('manual')"
                >
                    Manual
                </button>
            </div>

            <div class="notice" id="mode-description">
                Mode otomatis aktif. Kipas dikendalikan berdasarkan
                tingkat kelembapan sensor.
            </div>
        </section>

        <section class="card">
            <h2>Humidity Threshold</h2>
            <p class="description">
                Batas kelembapan untuk pengendalian kipas.
            </p>

            <div class="thresholds">
                <div class="threshold-box">
                    <h3 style="color:#dc2626;">65%</h3>
                    <p>Kipas menyala</p>
                </div>

                <div class="threshold-box">
                    <h3 style="color:#16a34a;">60%</h3>
                    <p>Kipas mati</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Current Humidity</h2>
            <p class="description">
                Pembacaan kelembapan terakhir dari sensor DHT22.
            </p>

            <div class="humidity-value" id="humidity-value">
                -- %
            </div>

            <div class="humidity-label">
                Relative Humidity
            </div>

            <div class="notice" id="humidity-description">
                Menunggu data sensor...
            </div>
        </section>

        <section class="card wide">
            <h2>Control Information</h2>

            <p class="description">
                Sistem menggunakan metode hysteresis untuk
                menghindari kipas terlalu sering menyala dan mati
                ketika kelembapan berada di sekitar batas pengaturan.
            </p>
        </section>

    </div>

</main>

<script>

let currentMode = "automatic";
let fanStatus = 0;
let currentHumidity = null;

const FAN_ON_THRESHOLD = 65;
const FAN_OFF_THRESHOLD = 60;

// Memperbarui tampilan kipas
function updateFanDisplay() {
    const state = document.getElementById("fan-state");
    const description = document.getElementById("fan-description");
    const toggle = document.getElementById("manual-toggle");

    if (fanStatus === 1) {
        state.textContent = "FAN ON";
        state.className = "status-on";
        description.textContent = "Kipas sedang aktif.";
        toggle.textContent = "Turn Fan OFF";
    } else {
        state.textContent = "FAN OFF";
        state.className = "status-off";
        description.textContent = "Kipas sedang tidak aktif.";
        toggle.textContent = "Turn Fan ON";
    }

    toggle.disabled = currentMode !== "manual";

    document.getElementById("auto-btn")
        .classList.toggle("active", currentMode === "automatic");

    document.getElementById("manual-btn")
        .classList.toggle("active", currentMode === "manual");

    document.getElementById("mode-description").textContent =
        currentMode === "automatic"
        ? "Mode otomatis aktif. Kipas dikendalikan berdasarkan tingkat kelembapan sensor."
        : "Mode manual aktif. Gunakan tombol untuk mengatur kipas.";
}

// Mengirim pengaturan ke database
async function saveControl(mode, status = null) {
    const body = { mode };

    if (status !== null) {
        body.fan_status = status;
    }

    try {
        const response = await fetch("api/control.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(body)
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
            throw new Error(result.message || "Gagal menyimpan pengaturan");
        }

        currentMode = result.mode;
        fanStatus = Number(result.fan_status);

        updateFanDisplay();

        return true;

    } catch (error) {
        alert("Gagal menyimpan pengaturan kipas: " + error.message);
        console.error(error);
        return false;
    }
}

// Mengambil konfigurasi dari database
async function loadControl() {
    try {
        const response = await fetch(
            "api/get-control.php?t=" + Date.now()
        );

        const result = await response.json();

        if (result.status === "success") {
            currentMode = result.data.mode;
            fanStatus = Number(result.data.fan_status);
            updateFanDisplay();
        }

    } catch (error) {
        console.error("Gagal membaca konfigurasi kipas:", error);
    }
}

// Mengganti mode pengoperasian
async function setMode(mode) {
    await saveControl(mode);
}

// Mengubah kondisi kipas secara manual
async function toggleFan() {
    if (currentMode !== "manual") return;

    const newStatus = fanStatus === 1 ? 0 : 1;

    await saveControl("manual", newStatus);
}

// Mengambil data sensor terbaru
async function loadSensorData() {
    try {
        const response = await fetch(
            "api/latest.php?t=" + Date.now()
        );

        const result = await response.json();

        if (result.status !== "success") {
            document.getElementById("humidity-value").textContent = "-- %";
            return;
        }

        currentHumidity = Number(result.data.humidity);

        document.getElementById("humidity-value").textContent =
            currentHumidity.toFixed(2) + " %";

        if (currentHumidity >= FAN_ON_THRESHOLD) {
            document.getElementById("humidity-description").textContent =
                "Kelembapan mencapai batas aktivasi kipas.";
        } else if (currentHumidity <= FAN_OFF_THRESHOLD) {
            document.getElementById("humidity-description").textContent =
                "Kelembapan berada pada batas kipas mati.";
        } else {
            document.getElementById("humidity-description").textContent =
                "Kelembapan berada di zona hysteresis.";
        }

    } catch (error) {
        console.error("Gagal mengambil data sensor:", error);
    }
}

// Inisialisasi halaman
async function initializePage() {
    await loadControl();
    await loadSensorData();
}

initializePage();

setInterval(loadSensorData, 3000);
</script>

</body>
</html>
