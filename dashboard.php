<?php
session_start();
$conn = mysqli_connect("localhost","root","","user_system");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
    header("Location: dashboard.php");
}

// search
$search="";
if(isset($_POST['search'])){
    $search=$_POST['search'];
    $result=mysqli_query($conn,"SELECT * FROM users WHERE name LIKE '%$search%' OR email LIKE '%$search%'");
}else{
    $result=mysqli_query($conn,"SELECT * FROM users");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body{
    background: linear-gradient(to right,#1abc9c,#16a085);
    font-family: Arial;
}

/* container box */
.container{
    width: 90%;
    margin: 50px auto;
    background: #e8f8f5;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}

/* table */
table{
    width: 100%;
    border-collapse: collapse;
    background: #d1f2eb;
}

th{
    background: #117864;
    color: white;
}

th,td{
    padding: 12px;
    text-align: center;
}

tr:nth-child(even){
    background: #a3e4d7;
}

/* links */
a{
    text-decoration: none;
    margin: 5px;
}

.edit{
    color: blue;
}

.delete{
    color: red;
}

/* buttons */
.btn{
    padding: 8px 15px;
    background: #148f77;
    color: white;
    border-radius: 5px;
    border:none;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="container">

<h2>User Dashboard</h2>

<form method="POST">
<input type="text" name="search" placeholder="Search">
<button class="btn">Search</button>
</form>

<br>

<a href="add.php" class="btn">Add User</a>

<br><br>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
<a href="dashboard.php?delete=<?php echo $row['id']; ?>" class="delete">Delete</a>
</td>
</tr>
<?php } ?>

</table>

<br><br>

<!-- 🔥 Logout Button -->
<a href="logout.php">
<button class="btn">Logout</button>
</a>

</div>

</body>
</html>