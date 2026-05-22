<?php
session_start();
include 'db.php';

if($_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit();
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if(empty($cart)){
    echo "Cart is empty";
    exit();
}

/* =========================
   PROCESS PURCHASE
========================= */

foreach($cart as $product_id => $qty){

    // Get current stock
    $result = mysqli_query($conn, "SELECT quantity FROM products WHERE id='$product_id'");
    $row = mysqli_fetch_assoc($result);

    if($row){

        $current_stock = $row['quantity'];

        // Check if enough stock
        if($current_stock >= $qty){

            // Reduce stock
            $new_stock = $current_stock - $qty;

            mysqli_query($conn,
            "UPDATE products SET quantity='$new_stock' WHERE id='$product_id'");

        } else {
            echo "Not enough stock for product ID: $product_id";
            exit();
        }
    }
}

/* =========================
   CLEAR CART AFTER PURCHASE
========================= */
unset($_SESSION['cart']);

echo "<h2>Purchase Successful 🎉</h2>";
echo "<a href='dashboard.php'>Back to Shop</a>";
?>