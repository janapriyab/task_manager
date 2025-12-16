<?php
$servername = "sqlXXX.infinityfree.com";
$username = "if0_40287487";
$password = "YOUR_INFINITYFREE_PASSWORD";
$dbname = "if0_40287487_taskmanager";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Live DB connection failed: " . $conn->connect_error);
}
?>
