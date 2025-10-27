<?php 
	include 'database.php';

//Fetch Existing Data
if (isset($_GET['id'])) {
	$id = $_GET['id'];
	$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
	$row = mysqli_fetch_assoc($result);
}

//Update Data
if (isset($_POST['update'])) {
	$id = $_POST['id'];
	$Name = $_POST['Name'];
	$Email = $_POST['Email'];
	$sql = "UPDATE users SET Name='$Name', Email='$Email' WHERE id=$id";
	mysqli_query($conn, $sql);
	header("Location: index.php"); //Redirect to main page
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit Users</title>
</head>
<body>
	<h2>Edit Users</h2>
	<form method="POST">
		<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
		<input type="text" name="Name" value="<?php echo $row['Name']; ?>" required>
		<input type="text" name="Email" value="<?php echo $row['Email']; ?>" required>
		<button type="submit" name="update">Update</button>
	</form>
</body>
</html>