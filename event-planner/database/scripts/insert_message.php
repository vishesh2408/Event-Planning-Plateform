<?php

$dbPath = __DIR__ . '/../database.sqlite';
if (!file_exists($dbPath)) {
    echo "DB not found: $dbPath\n";
    exit(1);
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $db->prepare('INSERT INTO messages (event_id, recipient_type, recipient_id, subject, message, sender_type, sender_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, datetime("now"), datetime("now"))');
    $stmt->execute([null, 'user', 1, 'Smoke', 'Smoke via script', 'user', 1]);

    echo "Inserted message id: " . $db->lastInsertId() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
