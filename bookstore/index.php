<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>

<head>
<title>Online Book Store</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="hero">
<h1>Welcome to Online Book Store</h1>
<p>Discover books from different genres</p>
</div>

<div class="container">

<h2>Available Books</h2>

<div class="book-grid">

<?php
$result = $conn->query("SELECT * FROM books");

while($row = $result->fetch_assoc()){
?>

<a class="book-link" href="book_details.php?id=<?php echo $row['id']; ?>">

<div class="book-card">

<img src="uploads/<?php echo $row['image']; ?>">

<h3><?php echo $row['title']; ?></h3>

</div>

</a>

<?php } ?>

</div>

</div>

<div class="footer">
<p>Online Book Store</p>
</div>

</body>
</html>