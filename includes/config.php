 
<?php
// Database credentials
$host = "localhost";   // or 127.0.0.1
$user = "root";        // default XAMPP username
$pass = "";            // default XAMPP password (empty)
$dbname = "jpk_interiors";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}
?>
