<?php
$db = [
    'host'   => 'localhost',
    'user'   => 'root',
    'pass'   => '',
    'dbname' => 'products_db',
];
if (file_exists(__DIR__ . '/db.config.php')) {
    $override = require __DIR__ . '/db.config.php';
    $db = array_merge($db, $override);
}
$conn = new mysqli($db['host'], $db['user'], $db['pass'], $db['dbname']);
if ($conn->connect_error) {
    die("اتصال نشد! مشکل: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>