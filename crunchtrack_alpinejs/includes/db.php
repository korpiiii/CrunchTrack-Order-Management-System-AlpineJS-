<?php
require_once __DIR__ . '/../config.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage() . "<br><br>
    <strong>IMPORTANT:</strong> Make sure you have:
    <ol>
        <li>Created the 'crunchtrack' database in phpMyAdmin</li>
        <li>Imported the schema.sql file</li>
        <li>Updated the database credentials in config.php if needed</li>
    </ol>");
}
?>
