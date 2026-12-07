<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sensor Monitoring - Smart Medicine Storage</title>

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

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .card-header h2 {
            font-size: 17px;
        }

        .card-header p {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }

        .refresh-label {
            color: #64748b;
            font-size: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            padding: 15px;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #eef2f7;
            font-size: 13px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .on {
            background: #dcfce7;
            color: #15803d;
        }

        .off {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #94a3b8;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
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

    <a href="monitoring.php" class="menu-item active">
        ◷ &nbsp; Sensor Monitoring
    </a>

    <a href="fan-control.php" class="menu-item">
        ◉ &nbsp; Fan Control
    </a>
</aside>

<main class="main">

    <div class="header">
        <div>
            <h1>Sensor Monitoring</h1>
            <p>Riwayat pemantauan suhu dan kelembapan ruang penyimpanan obat.</p>
        </div>

        <div class="system-status">
            ● System Online
        </div>
    </div>

    <section class="card">

        <div class="card-header">
            <div>
                <h2>Sensor Data History</h2>
                <p>Riwayat pembacaan sensor DHT22</p>
            </div>

            <div class="refresh-label">
                Auto refresh: 3 detik
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Temperature</th>
                        <th>Humidity</th>
                        <th>Fan Status</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>

                <tbody id="sensor-table">
                    <tr>
                        <td colspan="5" class="empty">
                            Memuat data sensor...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="footer" id="total-data">
            Menunggu data...
        </div>

    </section>

</main>

<script>
async function loadHistory() {
    const table = document.getElementById("sensor-table");
    const total = document.getElementById("total-data");

    try {
        const response = await fetch("api/history.php?t=" + Date.now());
        if (!response.ok) {
            throw new Error("HTTP " + response.status);
        }

        const result = await response.json();

        if (result.status !== "success") {
            throw new Error("Gagal mengambil data");
        }

        if (result.data.length === 0) {
            table.innerHTML = `
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data sensor.
                    </td>
                </tr>
            `;
            total.textContent = "Total data: 0";
            return;
        }

        table.innerHTML = result.data.map((item, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${Number(item.temperature).toFixed(2)} °C</td>
                <td>${Number(item.humidity).toFixed(2)} %</td>
                <td>
                    <span class="status ${Number(item.fan_status) === 1 ? "on" : "off"}">
                        ${Number(item.fan_status) === 1 ? "ON" : "OFF"}
                    </span>
                </td>
                <td>${item.created_at}</td>
            </tr>
        `).join("");

        total.textContent = "Total data ditampilkan: " + result.total_data;

    } catch (error) {
        table.innerHTML = `
            <tr>
                <td colspan="5" class="empty">
                    Gagal memuat data sensor. Periksa koneksi server.
                </td>
            </tr>
        `;
        total.textContent = "Koneksi API bermasalah.";
        console.error(error);
    }
}

loadHistory();
setInterval(loadHistory, 3000);
</script>

</body>
</html>
