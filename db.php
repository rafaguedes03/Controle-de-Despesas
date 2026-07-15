<?php
$dbFile = __DIR__ . '/database.sqlite';
$exists = file_exists($dbFile);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!$exists) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS expenses (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            descricao TEXT, valor REAL, data TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
}