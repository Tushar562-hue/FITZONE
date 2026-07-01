<?php

$host = "sql305.infinityfree.com";
$user = "if0_41960456";
$password = "dKqLlQ4c5m1wX9o";
$database = "if0_41960456_fitzone_db";

// Local XAMPP
if (
    strpos($_SERVER['HTTP_HOST'], 'localhost') !== false ||
    $_SERVER['SERVER_NAME'] === '127.0.0.1'
) {
    $host = "127.0.0.1";
    $user = "root";
    $password = "";
    $database = "fitzone_db";
}

try {

    $conn = new mysqli(
        $host,
        $user,
        $password,
        $database
    );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

} catch (Exception $e) {

    die("Database connection failed: " . $e->getMessage());
}
?>