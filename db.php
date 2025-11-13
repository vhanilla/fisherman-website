<?php
$host = "localhost"; 
$db_name = "fisherman_db"; 
$db_user = "root";    // default XAMPP MySQL user
$db_pass = "";        // default XAMPP MySQL password is empty

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Database connected!";
?>
