<?php

if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1';
    $port = 3307;
} else {
    $host = 'localhost';
    $port = 3306;
}

$db = 'np03cs4a250223';
$user = 'np03cs4a250223';
$pass = 'nRes6zNN6bUEkj';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

?>