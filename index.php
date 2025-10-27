<?php 
include 'database.php';
if (isset($_POST['submit'])) {
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $sql = "INSERT INTO users(Name, Email) VALUES ('$Name', '$Email')";
    mysqli_query($conn,$sql);
}

if (isset($_GET['delete'])) {
	$id = $_GET['delete'];
	$sql = "DELETE FROM users WHERE id = $id";
	mysqli_query($conn,$sql);
}
?>

<!DOCTYPE html>
<html>

    <head>
        <title>Simple PHP Crud System</title>
    </head>

<!-- <h2>Student(s) List</h2> -->

    <body>
        <h1>Simple PHP Crud System</h1>
        <form action="" method="POST" >
            <input type="text" Name="Name" placeholder="Enter your Name" required >
            <input type="email" Name="Email" placeholder="Enter your Email" required >
            <button type="submit" Name="submit"> add user </button>
        </form>    

        <h2> User List </h2>
        <table border=1>
            <tr>
                <th>ID</th>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>ACTION</th>
            </tr>
            <?php 
                $result = mysqli_query($conn, "SELECT * FROM users");
                WHILE ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
							<td>{$row['id']}</td>
							<td>{$row['Name']}</td>
							<td>{$row['Email']}</td>
							<td>
							<a href='?delete={$row['id']}'>Delete</a>
							<a href='edit.php?id={$row['id']}'>Edit</a>
							</td>							
						  </tr>";
                }
            ?>
        </table> 
    </body>
</html>