<?php
$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$db = 'db_e_commerce';
try {
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SHOW TABLES LIKE 'filament_users'");
    $exists = $stmt->fetch(PDO::FETCH_NUM);
    if ($exists) {
        $cnt = $pdo->query("SELECT COUNT(*) FROM filament_users")->fetchColumn();
        echo "FILAMENT_USERS_COUNT:" . $cnt . "\n";
    } else {
        echo "NO_TABLE\n";
    }
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
