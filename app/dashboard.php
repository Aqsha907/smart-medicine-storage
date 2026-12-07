<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Medicine Storage</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #172033;
        }
        .menu-item {
            display: block;
            text-decoration: none;
            cursor: pointer;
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
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            background: #14213d;
            color: white;
            padding: 28px 20px;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #2563eb;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 15px;
            letter-spacing: .5px;
        }

        .brand p {
            font-size: 10px;
            color: #9caec9;
            margin-top: 4px;
        }

        .menu-label {
            font-size: 10px;
            color: #8293b1;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
        }

        .menu-item {
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 8px;
            font-size: 13px;
            color: #c3cfe0;
        }

        .menu-item.active {
            background: #2563eb;
            color: white;
        }

        .sidebar-bottom {
            margin-top: 45px;
            padding: 15px;
            background: #1d3154;
            border-radius: 10px;
            font-size: 11px;
            color: #c3cfe0;
            line-height: 1.7;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: #7b8799;
            font-size: 12px;
            margin-top: 7px;
        }

        .online {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 30px;
            padding: 10px 15px;
            font-size: 11px;
            font-weight: 700;
        }

        .online.offline {
            background: #fee2e2;
            color: #b91c1c;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #16a34a;
        }

        .offline .dot {
            background: #dc2626;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        /* SENSOR CARDS */
        .sensor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 3px 12px rgba(20, 33, 61, .035);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sensor-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .temperature-icon {
            background: #fff0e6;
            color: #ea580c;
        }

        .humidity-icon {
            background: #e8f2ff;
            color: #2563eb;
        }

        .card-label {
            font-size: 12px;
            color: #7b8799;
            font-weight: 600;
            margin-top: 20px;
        }

        .card-value {
            font-size: 34px;
            font-weight: 800;
            margin-top: 8px;
            letter-spacing: -1px;
        }

        .card-description {
            font-size: 11px;
            color: #9aa4b2;
            margin-top: 8px;
        }

        .humidity-bar {
            height: 7px;
            background: #e8edf5;
            border-radius: 10px;
            margin-top: 18px;
            overflow: hidden;
        }

        .humidity-fill {
            height: 100%;
            width: 0%;
            background: #2563eb;
            border-radius: 10px;
            transition: width .5s;
        }

        .sensor-state {
            font-size: 10px;
            padding: 7px 10px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #64748b;
            font-weight: 700;
        }

        .sensor-state.warning {
            background: #fff7ed;
            color: #c2410c;
        }

        /* FAN */
        .fan-card {
            margin-bottom: 25px;
        }

        .fan-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 18px;
        }

        .fan-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .fan-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            background: #e8f7ef;
            border-radius: 14px;
            font-size: 26px;
        }

        .fan-name {
            font-size: 16px;
            font-weight: 700;
        }

        .fan-description {
            color: #94a0b1;
            font-size: 11px;
            margin-top: 6px;
        }

        .fan-badge {
            padding: 9px 16px;
            border-radius: 25px;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 800;
        }

        .fan-badge.off {
            background: #f1f5f9;
            color: #64748b;
        }

        /* FOOTER */
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            color: #8793a5;
            font-size: 11px;
            padding: 5px 2px;
        }

        @media(max-width: 750px) {
            .sidebar {
                display: none;
            }

            .main {
                padding: 22px 16px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .sensor-grid {
                gap: 12px;
            }

            .card {
                padding: 16px;
            }

            .card-value {
                font-size: 27px;
            }
        }

        @media(max-width: 420px) {
            .sensor-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">✚</div>
            <div>
                <h2>SMART MEDICINE</h2>
                <p>Storage Monitoring</p>
            </div>
        </div>

        <div class="menu-label">MAIN MENU</div>

        <a href="dashboard.php" class="menu-item active">
            ▦ &nbsp; Dashboard
        </a>

        <a href="monitoring.php" class="menu-item">
            ◷ &nbsp; Sensor Monitoring
        </a>

        <a href="fan-control.php" class="menu-item">
            ◉ &nbsp; Fan Control
        </a>

        <div class="sidebar-bottom">
            <strong>SMART MEDICINE STORAGE</strong>
            <br>
            IoT-based environmental monitoring system for medicine storage.
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Overview</h1>
                <p>Monitoring kondisi ruang penyimpanan obat</p>
            </div>

            <div class="online" id="connection">
                <span class="dot"></span>
                <span id="connectionText">CONNECTING</span>
            </div>
        </header>

        <h3 class="section-title">Environmental Monitoring</h3>

        <section class="sensor-grid">

            <div class="card">
                <div class="card-top">
                    <div class="sensor-icon temperature-icon">🌡</div>
                    <span class="sensor-state" id="temperatureState">WAITING</span>
                </div>

                <div class="card-label">TEMPERATURE</div>
                <div class="card-value" id="temperature">-- °C</div>
                <div class="card-description">
                    Suhu ruang penyimpanan
                </div>
            </div>

            <div class="card">
                <div class="card-top">
                    <div class="sensor-icon humidity-icon">💧</div>
                    <span class="sensor-state" id="humidityState">WAITING</span>
                </div>

                <div class="card-label">AIR HUMIDITY</div>
                <div class="card-value" id="humidity">-- %</div>
                <div class="humidity-bar">
                    <div class="humidity-fill" id="humidityFill"></div>
                </div>
                <div class="card-description">
                    Kelembapan udara ruangan
                </div>
            </div>

        </section>

        <h3 class="section-title">Device Monitoring</h3>

        <div class="card fan-card">

            <div class="card-top">
                <div>
                    <div class="card-label" style="margin-top:0">
                        AUTOMATIC COOLING SYSTEM
                    </div>
                    <h3 style="margin-top:7px;font-size:16px">
                        Fan Status
                    </h3>
                </div>
                <div class="sensor-icon" style="background:#e8f7ef">
                    🌀
                </div>
            </div>

            <div class="fan-content">

                <div class="fan-info">
                    <div class="fan-icon">🌀</div>

                    <div>
                        <div class="fan-name" id="fanName">
                            Menunggu data
                        </div>
                        <div class="fan-description" id="fanDescription">
                            Status perangkat belum tersedia
                        </div>
                    </div>
                </div>

                <div class="fan-badge" id="fanBadge">
                    WAITING
                </div>

            </div>

        </div>

        <div class="footer">
            <span>Smart Medicine Storage © 2026</span>
            <span id="updated">Last update: --</span>
        </div>

    </main>

</div>

<script>

async function updateDashboard() {

    const connection = document.getElementById("connection");

    try {

        // Mengambil data sensor dan konfigurasi kipas
        const [sensorResponse, controlResponse] = await Promise.all([
            fetch("api/latest.php?t=" + Date.now(), {
                cache: "no-store"
            }),

            fetch("api/get-control.php?t=" + Date.now(), {
                cache: "no-store"
            })
        ]);

        if (!sensorResponse.ok || !controlResponse.ok) {
            throw new Error("Server error");
        }

        const sensorResult = await sensorResponse.json();
        const controlResult = await controlResponse.json();

        if (sensorResult.status !== "success") {
            throw new Error("Data sensor belum tersedia");
        }

        if (controlResult.status !== "success") {
            throw new Error("Data kontrol kipas belum tersedia");
        }

        const data = sensorResult.data;
        const control = controlResult.data;

        const temperature = Number(data.temperature);
        const humidity = Number(data.humidity);
        const fanStatus = Number(control.fan_status);
        const fanMode = control.mode;

        if (
            !Number.isFinite(temperature) ||
            !Number.isFinite(humidity) ||
            ![0, 1].includes(fanStatus)
        ) {
            throw new Error("Format data tidak valid");
        }

        // Connection status
        connection.classList.remove("offline");

        document.getElementById("connectionText").textContent =
            "SYSTEM ONLINE";

        // Temperature
        document.getElementById("temperature").textContent =
            temperature.toFixed(1) + " °C";

        document.getElementById("temperatureState").textContent =
            "RECEIVED";

        // Humidity
        document.getElementById("humidity").textContent =
            humidity.toFixed(1) + " %";

        document.getElementById("humidityFill").style.width =
            Math.max(0, Math.min(100, humidity)) + "%";

        const humidityState =
            document.getElementById("humidityState");

        if (humidity >= 65) {
            humidityState.textContent = "HIGH";
            humidityState.classList.add("warning");
        } else {
            humidityState.textContent = "NORMAL";
            humidityState.classList.remove("warning");
        }

        // Fan Status dari tabel fan_control
        const fanName = document.getElementById("fanName");
        const fanDescription =
            document.getElementById("fanDescription");
        const fanBadge = document.getElementById("fanBadge");

        if (fanStatus === 1) {

            fanName.textContent = "Fan Active";

            fanDescription.textContent =
                "Kipas menyala - Mode " + fanMode;

            fanBadge.textContent = "ON";
            fanBadge.classList.remove("off");

        } else {

            fanName.textContent = "Fan Inactive";

            fanDescription.textContent =
                "Kipas mati - Mode " + fanMode;

            fanBadge.textContent = "OFF";
            fanBadge.classList.add("off");
        }

        // Last update
        document.getElementById("updated").textContent =
            "Last update: " + data.created_at;

    } catch (error) {

        connection.classList.add("offline");

        document.getElementById("connectionText").textContent =
            "CONNECTION ERROR";

        console.error("Dashboard error:", error);
    }
}

updateDashboard();

setInterval(updateDashboard, 3000);
</script>

</body>
</html>
