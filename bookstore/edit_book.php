<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM books WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

$title = $_POST['title'];
$price = $_POST['price'];
$genre = $_POST['genre'];
$author = $_POST['author'];
$summary = $_POST['summary'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

if($image != ""){

move_uploaded_file($tmp,"uploads/".$image);

$conn->query("UPDATE books SET
title='$title',
price='$price',
genre='$genre',
author='$author',
summary='$summary',
image='$image'
WHERE id=$id");

}else{

$conn->query("UPDATE books SET
title='$title',
price='$price',
genre='$genre',
author='$author',
summary='$summary'
WHERE id=$id");

}

header("Location: admin_dashboard.php");
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST" enctype="multipart/form-data">

<h2>Update Book</h2>

<input name="title" value="<?php echo $row['title']; ?>">

<input name="price" value="<?php echo $row['price']; ?>">
<input name="author" value="<?php echo $row['author']; ?>">

<input name="genre" value="<?php echo $row['genre']; ?>">
<textarea name="summary"><?php echo $row['summary']; ?></textarea>

<p>Current Image:</p>
<img src="uploads/<?php echo $row['image']; ?>" width="120">

<input type="file" name="image">

<button name="update">Update Book</button>

</form>