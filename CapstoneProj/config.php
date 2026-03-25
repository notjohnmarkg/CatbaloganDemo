<?php
$host = "localhost";      // Use Hostinger host later
$dbname = "catbalogan_db";
$user = "root";           // Your local MySQL username
$pass = "";               // Your local MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>