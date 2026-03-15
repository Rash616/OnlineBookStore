<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM books WHERE id=$id");
$book = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
<title>Order Book</title>
<link rel="stylesheet" href="style.css">

<style>

/* ORDER PAGE */

.order-layout{
display:flex;
gap:60px;
align-items:flex-start;
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* LEFT SIDE */

.order-book{
width:40%;
text-align:center;
}

.order-book img{
width:260px;
border-radius:8px;
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

.order-book h3{
margin-top:15px;
}

.order-book .price{
font-size:20px;
color:#27ae60;
margin-top:5px;
}

/* RIGHT SIDE FORM */

.order-form{
width:60%;
}

.order-form input,
.order-form select{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
font-size:15px;
}

.order-title{
text-align:center;
margin-bottom:30px;
}

</style>

</head>

<body>

<div class="container">

<h2 class="order-title">Order Book</h2>

<div class="order-layout">

<!-- LEFT SIDE BOOK -->

<div class="order-book">

<img src="uploads/<?php echo $book['image']; ?>">

<h3><?php echo $book['title']; ?></h3>

<p class="price">Price: Rs<?php echo $book['price']; ?></p>

</div>


<!-- RIGHT SIDE ORDER FORM -->

<div class="order-form">

<form action="place_order.php" method="POST">

<input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
<input type="hidden" name="price" value="<?php echo $book['price']; ?>">

<input type="text" name="name" placeholder="Your Name" required>

<input type="text" name="address" placeholder="Your Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="number" name="quantity" placeholder="Quantity" min="1" required>

<select name="payment_method" required>

<option value="">Select Payment Method</option>
<option value="Cash On Delivery">Cash On Delivery</option>
<option value="Card">Credit/Debit Card</option>
<option value="UPI">UPI</option>

</select>

<button class="order-btn">Final Order</button>

</form>

</div>

</div>

</div>

</body>
</html>