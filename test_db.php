<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=sigmap_laravel', 'root', '');
    echo "DB connection OK\n";
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(', ', $tables) . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
