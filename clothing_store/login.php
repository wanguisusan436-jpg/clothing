<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $result = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['role'] = $row['role'];

        // AUTO REDIRECT BASED ON ROLE
        if($row['role'] == "admin"){
            header("Location: admin_dashboard.php");
        }
        elseif($row['role'] == "manager"){
            header("Location: manager_dashboard.php");
        }
        else{
            header("Location: user_dashboard.php");
        }
        exit();

    } else {
        echo "<script>alert('Invalid Login Details');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">

<div class="form-box">

<h2>Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</div>

</body>
</html>