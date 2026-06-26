<?php
session_start();

// Example configuration – replace with your own credentials
$host = 'localhost';            // MySQL host
$dbname = 'sesca_redireccion';   // Database name
$username = 'YOUR_DB_USER';      // Database user
$password = 'YOUR_DB_PASSWORD'; // Database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error connecting to the database: " . $e->getMessage());
}
?>
