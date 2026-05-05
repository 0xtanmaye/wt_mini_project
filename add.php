<?php include('config.php'); ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
<h2>Add New Student</h2>
<form method="POST" onsubmit="return validateForm()">
	<label>Name:</label>
	<input type="text" name="name" required>
	<label>Email:</label>
	<input type="email" name="email" required>
	<label>Course:</label>
	<input type="text" name="course" required>
	<label>Age:</label>
	<input type="number" name="age" min="10" max="100" required>
	<input type="submit" name="submit" value="Add Student" class="btn-submit">
	<a href="index.php" class="btn-back">Back</a>
</form>

<?php
if (isset($_POST['submit'])) {
	$name = trim($_POST['name']);
	$email = trim($_POST['email']);
	$course = trim($_POST['course']);
	$age = $_POST['age'];

	$check = $conn->query("SELECT * FROM students WHERE email='$email'");
	if ($check->num_rows > 0) {
		echo "<p class='error'>Email already exists!</p>";
	} else {
		$sql = "INSERT INTO students (name, email, course, age) VALUES ('$name','$email','$course','$age')";
		if ($conn->query($sql)) {
			echo "<p class='success'>Student added successfully!</p>";
		} else {
			echo "<p class='error'>Error: " . $conn->error . "</p>";
		}
	}
}
?>
</div>
<script>
function validateForm() {
	const name = document.querySelector('[name="name"]').value;
	if (name.length < 3) {
		alert("Name must be at least 3 characters.");
		return false;
	}
	return true;
}
</script>
</body>
</html>
