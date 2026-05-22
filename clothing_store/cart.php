<?php
session_start();
include 'db.php';

if($_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit();
}

/* =========================
   REMOVE SINGLE ITEM
========================= */
if(isset($_POST['remove_item'])){
    $id = $_POST['product_id'];

    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
}

/* =========================
   CLEAR CART
========================= */
if(isset($_POST['clear_cart'])){
    unset($_SESSION['cart']);
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>

<style>
body{
    font-family: Arial;
    margin: 0;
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
}

h2{
    text-align: center;
    margin-top: 20px;
}

.container{
    padding: 20px;
    text-align: center;
}

.cart-item{
    background: white;
    padding: 15px;
    margin: 15px auto;
    width: 60%;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
    text-align: left;
}

button{
    padding: 10px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    margin-top: 10px;
}

.remove{
    background: red;
    color: white;
}

.clear{
    background: black;
    color: white;
}

.checkout{
    background: green;
    color: white;
}

.empty{
    text-align: center;
    font-size: 20px;
    margin-top: 50px;
}
</style>
</head>

<body>

<div class="navbar">
    <a href="dashboard.php">Back to Shop</a>
    <a href="logout.php">Logout</a>
</div>

<h2>My Cart 🛒</h2>

<div class="container">

<?php if(empty($cart)){ ?>

    <div class="empty">Your cart is empty 🛒</div>

<?php } else { ?>

    <?php foreach($cart as $product_id => $qty){

        $result = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
        $row = mysqli_fetch_assoc($result);

        if($row){
    ?>

    <div class="cart-item">

        <h3><?php echo $row['product_name']; ?></h3>
        <p>Category: <?php echo $row['category']; ?></p>
        <p>Size: <?php echo $row['size']; ?></p>
        <p>Color: <?php echo $row['color']; ?></p>

        <p><strong>Quantity:</strong> <?php echo $qty; ?></p>

        <!-- REMOVE ITEM -->
        <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            <button class="remove" name="remove_item">Remove Item</button>
        </form>

    </div>

    <?php } } ?>

    <!-- CHECKOUT -->
    <form action="checkout.php" method="POST">
        <button class="checkout">Checkout Now</button>
    </form>

    <!-- CLEAR CART -->
    <form method="POST">
        <button class="clear" name="clear_cart">Clear Cart</button>
    </form>

<?php } ?>

</div>

</body>
</html>