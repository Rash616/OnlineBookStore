<?php
include 'db.php';

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>

.admin-table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.admin-table th, .admin-table td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

.admin-table th{
background:#2c3e50;
color:white;
}

.btn-delete{
background:red;
color:white;
padding:6px 10px;
text-decoration:none;
border-radius:4px;
}

.btn-edit{
background:green;
color:white;
padding:6px 10px;
text-decoration:none;
border-radius:4px;
}

</style>

</head>

<body>

<div class="navbar">
<div class="nav-container">

<div class="logo">📚 Admin Panel</div>

<ul class="nav-links">
<li><a href="add_book.php">Add Book</a></li>
<li><a href="index.php">View Site</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>

</div>
</div>

<div class="container">

<h1>Admin Dashboard</h1>

<h2>Books List</h2>

<table class="admin-table">

<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Genre</th>
<th>Author</th>
<th>Price</th>
<th>Actions</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="uploads/<?php echo $row['image']; ?>" width="50">
</td>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['genre']; ?></td>

<td>Rs<?php echo $row['price']; ?></td>

<td>

<a class="btn-edit" href="edit_book.php?id=<?php echo $row['id']; ?>">Update</a>

<a class="btn-delete" href="delete_book.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this book?')">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>