
<?php
require_once __DIR__ . '/database.php';

try {
    $pdo = db();
    $pdo->query("SELECT 1");
    echo "NYAYA NEXUS DATABASE CONNECTED SUCCESSFULLY!";
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
