<?php
include 'db.php';

if(isset($_POST['signup'])){

$username=$_POST['username'];
$email=$_POST['email'];
$password=$_POST['password'];

$conn->query("INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')");

header("Location:index.php");
exit();

}
?>

<link rel="stylesheet" href="style.css">


<?php include 'navbar.php'; ?>

<form method="POST">

<h2>Signup</h2>

<input type="text" name="username" placeholder="Username">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button name="signup">Signup</button>

</form>