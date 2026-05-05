<?php include('config.php');
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="form-container">
<h2>Edit Student</h2>
<form method="POST">
	<label>Name:</label>
	<input type="text" name="name" value="<?php echo $row['name']; ?>" required>
	<label>Email:</label>
	<input type="email" name="email" value="<?php echo $row['email']; ?>" required>
	<label>Course:</label>
	<input type="text" name="course" value="<?php echo $row['course']; ?>" required>
	<label>Age:</label>
	<input type="number" name="age" value="<?php echo $row['age']; ?>" required>
	<input type="submit" name="update" value="Update Student" class="btn-submit">
	<a href="index.php" class="btn-back">Back</a>
</form>

<?php
if (isset($_POST['update'])) {
	$name = $_POST['name'];
	$email = $_POST['email'];
	$course = $_POST['course'];
	$age = $_POST['age'];

	$update = "UPDATE students SET name='$name', email='$email', course='$course', age='$age' WHERE id=$id";
	if ($conn->query($update)) {
		echo "<p class='success'>Record updated successfully!</p>";
	} else {
		echo "<p class='error'>Error updating record.</p>";
	}
}
?>
</div>
</body>
</html>
