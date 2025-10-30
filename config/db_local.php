<?php
$servername = "localhost";
$username = "root";  // default for XAMPP
$password = "";
$dbname = "task_manager_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
