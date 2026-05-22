<?php
session_start();

include 'db.php';

if($_SESSION['role'] != 'manager'){
    header("Location: login.php");
}

if(isset($_POST['add_product'])){

    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $quantity = $_POST['quantity'];

    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name,"uploads/".$image);

    $sql = "INSERT INTO products
    (product_name,category,size,color,quantity,image)

    VALUES
    ('$product_name','$category',
    '$size','$color','$quantity','$image')";

    mysqli_query($conn,$sql);

    echo "<script>alert('Product Added Successfully')</script>";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Manager Dashboard</title>

<style>

/* BACKGROUND */
body{
    margin: 0;
    font-family: Arial;
    background: linear-gradient(to right, gold, #ffcc00);
}

/* NAVBAR */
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

/* MAIN CONTAINER */
.container{
    width: 450px;
    margin: auto;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    margin-top: 40px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
}

/* TITLE */
h2{
    text-align: center;
    margin-bottom: 20px;
}

/* INPUTS */
input{
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

/* BUTTON */
button{
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: black;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    transition: 0.3s;
}

button:hover{
    background: gold;
    color: black;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

<a href="index.php">Home</a>

<a href="logout.php">Logout</a>

</div>

<!-- FORM CONTAINER -->
<div class="container">

<h2>Store Manager Dashboard</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="product_name"
placeholder="Product Name"
required>

<input type="text"
name="category"
placeholder="Category"
required>

<input type="text"
name="size"
placeholder="Size"
required>

<input type="text"
name="color"
placeholder="Color"
required>

<input type="number"
name="quantity"
placeholder="Quantity Available"
required>

<input type="file"
name="image"
required>

<button type="submit" name="add_product">
Add Product
</button>

</form>

</div>

</body>
</html>