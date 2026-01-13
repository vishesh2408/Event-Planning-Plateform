<?php
$dbPath = __DIR__ . '/../database.sqlite';
if (!file_exists($dbPath)) {
    echo "DB not found: $dbPath\n";
    exit(1);
}
try {
    $db = new PDO('sqlite:' . $dbPath);
    $stmt = $db->query("PRAGMA table_info('messages')");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($cols)) {
        echo "No 'messages' table found.\n";
        exit(0);
    }
    echo "messages table columns:\n";
    foreach ($cols as $c) {
        echo "- {$c['name']} (type={$c['type']}, notnull={$c['notnull']}, pk={$c['pk']})\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
