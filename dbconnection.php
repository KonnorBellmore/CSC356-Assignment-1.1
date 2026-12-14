<?php
// Set the database connection information.
$host = "localhost";
$db = "red_horizon_tours";
$user = "root";
$pass = "";

// Connect to the database using PDO.
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);

    // Enable database error handling.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed.");
}
?>