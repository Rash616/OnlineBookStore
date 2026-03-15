<?php
include 'db.php';

$id=$_GET['id'];

$result=$conn->query("SELECT * FROM books WHERE id=$id");
$row=$result->fetch_assoc();
?>

<link rel="stylesheet" href="style.css">

<div class="container book-page">

<div class="book-details">

<div class="book-image">
<img src="uploads/<?php echo $row['image']; ?>">
</div>

<div class="book-info">

<h1><?php echo $row['title']; ?></h1>

<p class="genre"><b>Genre:</b> <?php echo $row['genre']; ?></p>
<p class="author"><b>Author:</b> <?php echo $row['author']; ?></p>

<p class="price">Rs<?php echo $row['price']; ?></p><p class="summary"><?php echo $row['summary']; ?></p>

<form action="order.php" method="GET">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<button class="order-btn">Place Order</button>

</form>

</div>

</div>

</div>