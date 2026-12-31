<?php

require_once __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $conn = new PDO($dsn, $user, $pass, $options);
    echo "Database Connected Successfully!";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

?>