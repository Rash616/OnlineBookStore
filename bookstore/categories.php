<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>

<head>
<title>Categories</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">

<h2>Categories</h2>

<div class="category-grid">

<a href="category_books.php?genre=Novel">
<div class="category-card">Novel</div>
</a>

<a href="category_books.php?genre=Science">
<div class="category-card">Science</div>
</a>

<a href="category_books.php?genre=Technology">
<div class="category-card">Technology</div>
</a>

<a href="category_books.php?genre=History">
<div class="category-card">History</div>
</a>

</div>

</div>

</body>
</html>