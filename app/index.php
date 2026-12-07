
<?php

require_once __DIR__ . "/config/database.php";

echo "<h1>Smart Medicine Storage</h1>";
echo "<p>Server PHP dan Apache aktif.</p>";
echo "<p>Koneksi MySQL berhasil!</p>";

$stmt = $pdo->query("SELECT DATABASE()");
$dbname = $stmt->fetchColumn();

echo "<p>Database terhubung: " . $dbname . "</p>";

?>
