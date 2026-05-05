<?php include('config.php'); ?>
<!DOCTYPE html>
<html>
<head>
<title>Student Management System</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<div class="container">
	<h1>Student Management System</h1>
	<div class="top-bar">
		<form method="GET">
			<input type="text" name="search" placeholder="Search by name or course" value="<?php echo $_GET['search'] ?? ''; ?>">
			<button type="submit">Search</button>
		</form>
		<a href="add.php" class="btn-add">+ Add Student</a>
	</div>

	<table>
		<tr>
			<th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Age</th><th>Added</th><th>Action</th>
		</tr>

		<?php
		$search = $_GET['search'] ?? '';
		$query = "SELECT * FROM students WHERE name LIKE '%$search%' OR course LIKE '%$search%' ORDER BY id DESC";
		$result = $conn->query($query);

		if ($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				echo "<tr>
					<td>{$row['id']}</td>
					<td>{$row['name']}</td>
					<td>{$row['email']}</td>
					<td>{$row['course']}</td>
					<td>{$row['age']}</td>
					<td>{$row['created_at']}</td>
					<td>
						<a href='edit.php?id={$row['id']}' class='edit'>Edit</a> | 
						<a href='delete.php?id={$row['id']}' class='delete' onclick='return confirmDelete()'>Delete</a>
					</td>
				</tr>";
			}
		} else {
			echo "<tr><td colspan='7'>No records found.</td></tr>";
		}
		?>
	</table>
</div>
</body>
</html>
