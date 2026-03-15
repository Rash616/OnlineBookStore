<?php
include 'db.php';

if(isset($_POST['add'])){

$title = $_POST['title'];
$price = $_POST['price'];
$genre = $_POST['genre'];
$author = $_POST['author'];

$summary = $_POST['summary'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$path = "uploads/" . $image;

if(move_uploaded_file($tmp,$path)){

$sql = "INSERT INTO books(title,price,genre,author,summary,image)
VALUES('$title','$price','$genre','$author','$summary','$image')";

if($conn->query($sql)){
echo "Book Added Successfully";
}else{
echo "Database Error: ".$conn->error;
}

}else{
echo "Image Upload Failed";
}

}
?>
<link rel="stylesheet" href="style.css">

<form method="POST" enctype="multipart/form-data">

<h2>Add Book</h2>

<input name="title" placeholder="Title">

<input name="price" placeholder="Price">

<input name="genre" placeholder="Genre">

<input name="author" placeholder="author">

<textarea name="summary"></textarea>

<input type="file" name="image">

<button name="add">Add Book</button>

</form>