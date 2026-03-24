<?php
$conn = mysqli_connect("localhost","root","","user_system");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')");
    echo "<script>window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
body{
    background: linear-gradient(to right,#8e44ad,#c0392b);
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
    background: #e67e22;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.login-btn{
    background:#3498db;
    margin-top:10px;
}
</style>

</head>
<body>

<div class="container">
<h2>Register</h2>

<form method="POST">
<input type="text" name="name" placeholder="Enter Name" required>
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button name="register">Register</button>
</form>

<br>

<!-- 🔥 Login Button -->
<a href="login.php">
<button class="login-btn">Go to Login</button>
</a>

</div>

</body>
</html>