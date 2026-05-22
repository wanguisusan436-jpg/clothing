<?php
session_start();
include 'db.php';

if($_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit();
}

/* =========================
   ADD TO CART HANDLER
========================= */
if(isset($_POST['add_to_cart'])){
    $id = $_POST['product_id'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id] += 1; // increase qty
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

/* =========================
   REMOVE FROM CART HANDLER
========================= */
if(isset($_POST['remove_from_cart'])){
    $id = $_POST['product_id'];

    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
}

/* =========================
   GET PRODUCTS
========================= */
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<style>
body{
    margin: 0;
    font-family: Arial;
    background: linear-gradient(to right, gold, #ffcc00);
}

.navbar{
    background: black;
    padding: 15px;
}

.navbar a{
    color: white;
    text-decoration: none;
    margin-right: 20px;
    font-size: 18px;
}

h2{
    text-align: center;
    margin-top: 20px;
}

.container{
    padding: 20px;
    text-align: center;
}

.product{
    background: white;
    border-radius: 12px;
    padding: 15px;
    margin: 15px;
    width: 250px;
    display: inline-block;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
}

.product img{
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
}

button{
    padding: 10px 15px;
    margin-top: 10px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

.add{
    background: black;
    color: white;
}

.remove{
    background: red;
    color: white;
}
</style>
</head>

<body>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="cart.php">My Cart</a>
    <a href="logout.php">Logout</a>
</div>

<h2>Available Clothes</h2>

<div class="container">

<?php while($row = mysqli_fetch_assoc($result)){ 
    $id = $row['id'];
?>

<div class="product">

<img src="uploads/<?php echo $row['image']; ?>">

<h3><?php echo $row['product_name']; ?></h3>
<p>Category: <?php echo $row['category']; ?></p>
<p>Size: <?php echo $row['size']; ?></p>
<p>Color: <?php echo $row['color']; ?></p>
<p>Quantity: <?php echo $row['quantity']; ?></p>

<!-- ADD TO CART -->
<form method="POST">
    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
    <button class="add" name="add_to_cart">Add to Cart</button>
</form>

<!-- REMOVE FROM CART -->
<form method="POST">
    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
    <button class="remove" name="remove_from_cart">Remove</button>
</form>

</div>

<?php } ?>

</div>

</body>
</html>