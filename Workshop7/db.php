<?php
// db.php - Database Connection

$host = 'localhost';
$dbname = 'NP03CS4A240209';     
$username = 'NP03CS4A240209';
$password = 'uRvspXJ5te';             

// $host = 'localhost';
// $dbname = 'herald_db';     
// $username = 'root';
// $password = '';      
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Optional: for easier debugging
    // echo "Database connected successfully<br>";
} catch (PDOException $e) {
    // This will show the REAL error
    die("Connection failed: " . $e->getMessage());
}
?>