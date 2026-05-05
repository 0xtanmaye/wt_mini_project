<?php
$server = "localhost";
$user = "root";
$pass = "qwerty";
$db = "student_mgmt";

$conn = new mysqli($server, $user, $pass, $db);

if ($conn->connect_error) {
	die("Database Connection Failed: " . $conn->connect_error);
}
?>
