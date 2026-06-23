<?php

$host = $_ENV['DB_HOST']     ?? getenv('DB_HOST')     ?? 'localhost';
$user = $_ENV['DB_USER']     ?? getenv('DB_USER')     ?? 'root';
$pass = $_ENV['DB_PASS']     ?? getenv('DB_PASS')     ?? '';
$db   = $_ENV['DB_NAME']     ?? getenv('DB_NAME')     ?? 'mini_tuition';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>
