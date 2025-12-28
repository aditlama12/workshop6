<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$host = "localhost";     
$dbname = "school_db";   
$username = "root";     
$password = "";         
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connection successful!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
