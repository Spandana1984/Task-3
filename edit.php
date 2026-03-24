<?php
$conn = mysqli_connect("localhost","root","","user_system");

if(!$conn){
    die("Connection failed");
}

// id get
$id = $_GET['id'];

// fetch data
$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// update
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn,"UPDATE users SET name='$name', email='$email' WHERE id='$id'");

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

    <button name="update">Update</button>
</form>

</body>
</html>