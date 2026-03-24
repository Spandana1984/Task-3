<?php
session_start();
$conn = mysqli_connect("localhost","root","","user_system");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($result)>0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password,$row['password'])){
            $_SESSION['user'] = $row['email'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Wrong password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
    background: linear-gradient(to right,#3498db,#6dd5fa);
    font-family: Arial;
}

.container{
    width: 320px;
    margin: 120px auto;
    padding: 25px;
    background: white;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 0 10px gray;
}

input{
    width: 90%;
    padding: 10px;
    margin: 10px;
}

button{
    padding: 10px 20px;
    background: #2ecc71;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}
</style>

</head>
<body>

<div class="container">
<h2>Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button name="login">Login</button>
</form>
</div>

</body>
</html>