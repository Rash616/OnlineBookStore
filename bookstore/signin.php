<?php

include 'db.php';

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$result=$conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if($result->num_rows>0){

header("Location: index.php");
exit();

}else{

echo "Wrong login";

}

}

?>

<link rel="stylesheet" href="style.css">

<?php include 'navbar.php'; ?>

<form method="POST">

<h2>Login</h2>

<input type="email" name="email" placeholder="abc@gmail.com">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>