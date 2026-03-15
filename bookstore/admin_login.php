<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$username = trim($_POST['username']);
$password = trim($_POST['password']);

var_dump($_POST); // debugging

if($username === "admin@gmail.com" && $password === "12345"){

header("Location: admin_dashboard.php");
exit();

}else{

echo "Wrong admin login";

}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<?php include 'navbar.php'; ?>

<form method="POST">

<h2>Admin Login</h2>

<input type="email" name="username" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</body>
</html>