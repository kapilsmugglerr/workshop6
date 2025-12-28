<?php
// Database connection file for Student List Application
// Workshop 6: PHP & MySQL CRUD Application

$host = 'localhost';
$dbname = 'school_db';
$username = 'root';  // Default XAMPP username
$password = '';      // Default XAMPP password (empty)

try {
    // Create PDO connection with error mode set to exception
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Uncomment the line below to test connection
    // echo "Connected successfully to database!";
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
