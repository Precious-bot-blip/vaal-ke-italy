<?php

// Database Configuration Variables
$host     = 'sql308.infinityfree.com'; 
$db_name  = 'if0_41988868_vaal_ke_italy_db'; 
$username = 'if0_41988868'; 
$password = 'DAKHdyA3r6'; 
$charset  = 'utf8mb4';

// Data Source Name configuration string
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throws errors if SQL queries fail
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    PDO::ATTR_EMULATE_PREPARES   => false,                  
];

try {
    // Attempt to create the database connection instance
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>