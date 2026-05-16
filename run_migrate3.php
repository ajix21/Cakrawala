<?php
// Try various connection methods
set_time_limit(30);

$methods = [
    'TCP 127.0.0.1' => 'mysql:host=127.0.0.1;port=3306;dbname=sigmap_laravel;charset=utf8mb4',
    'TCP ::1'       => 'mysql:host=::1;port=3306;dbname=sigmap_laravel;charset=utf8mb4',
    'localhost'     => 'mysql:host=localhost;dbname=sigmap_laravel;charset=utf8mb4',
];

foreach ($methods as $label => $dsn) {
    echo "Trying $label...\n";
    flush();
    // Fork-free connect with alarm
    $start = microtime(true);
    try {
        $pdo = new PDO($dsn, 'root', '', [
            PDO::ATTR_TIMEOUT => 3,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $elapsed = round((microtime(true) - $start) * 1000);
        echo "  Connected in {$elapsed}ms!\n";
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "  Tables: " . (empty($tables) ? "(none)" : implode(', ', $tables)) . "\n";
        break; // use first working connection
    } catch (Exception $e) {
        $elapsed = round((microtime(true) - $start) * 1000);
        echo "  Failed ({$elapsed}ms): " . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
