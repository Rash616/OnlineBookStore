<?php
include 'db.php';

$genre=$_GET['genre'];

$result=$conn->query("SELECT * FROM books WHERE genre='$genre'");
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2><?php echo $genre; ?> Books</h2>

<div class="book-grid">

<?php while($row=$result->fetch_assoc()){ ?>

<div class="book-card">

<img src="uploads/<?php echo $row['image']; ?>">

<h3><?php echo $row['title']; ?></h3>

<p class="price">$<?php echo $row['price']; ?></p>

<p><?php echo $row['summary']; ?></p>

</div>

<?php } ?>

</div>

</div>