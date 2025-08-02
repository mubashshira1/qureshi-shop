<!-- includes/db.php -->
<?php
$host = "localhost";
$user = "root"; // default user for XAMPP
$pass = "";     // leave empty
$db = "qureshi_shop";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
