<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password
$dbname = 'smart_travel';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Attempt to create database if it doesn't exist (for fresh setup)
    try {
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
        $pdo->exec($sql);
        $pdo->exec("USE $dbname");
        
        // Import basic tables if they don't exist
        $sqlContent = file_get_contents(__DIR__ . '/../database.sql');
        $pdo->exec($sqlContent);
        
    } catch (PDOException $ex) {
        die("Connection failed: " . $ex->getMessage());
    }
}
?>
