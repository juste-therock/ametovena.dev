<?php

$host = "localhost";
$dbname = "yellow_pages_pro";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected successfully!";
    
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}