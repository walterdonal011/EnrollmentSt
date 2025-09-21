<?php
// Database connection settings
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'enrollment_db'; // Change to your actual database name

// Add these variables for compatibility with process_payment.php
$username = $user;
$password = $pass;

// MySQLi connection for backward compatibility
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die('<script>Swal.fire({icon: "error", title: "Database Connection Failed", text: "Could not connect to the database. Please try again later."});</script>');
}

// PDO connection for new handlers
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('<script>Swal.fire({icon: "error", title: "Database Connection Failed", text: "Could not connect to the database. Please try again later."});</script>');
}
?> 