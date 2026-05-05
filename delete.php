<?php
include('config.php');
$id = $_GET['id'];

if ($conn->query("DELETE FROM students WHERE id=$id")) {
	header("Location: index.php");
} else {
	echo "Error deleting record: " . $conn->error;
}
?>
