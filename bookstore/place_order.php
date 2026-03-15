<?php

include 'db.php';

$book_id = $_POST['book_id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];
$payment = $_POST['payment_method'];

$total = $price * $quantity;

$sql="INSERT INTO orders(book_id,name,address,phone,quantity,payment_method,total_price)
VALUES('$book_id','$name','$address','$phone','$quantity','$payment','$total')";

if($conn->query($sql)){

echo "<script>
alert('Order Placed Successfully!');
window.location='index.php';
</script>";

}else{
echo "Error placing order";
}

?>