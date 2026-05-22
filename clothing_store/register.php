<?php
session_start();
include 'db.php';

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email Already Exists');</script>";
    } else {

        mysqli_query($conn,
        "INSERT INTO users(fullname,email,password,role)
        VALUES('$fullname','$email','$password','$role')");

        $_SESSION['fullname'] = $fullname;
        $_SESSION['role'] = $role;

        // AUTO REDIRECT TO DASHBOARD
        if($role == "admin"){
            header("Location: admin_dashboard.php");
        }
        elseif($role == "manager"){
            header("Location: manager_dashboard.php");
        }
        else{
            header("Location: user_dashboard.php");
        }
        exit();
    }
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">

<div class="form-box">

<h2>Register</h2>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role">
<option value="user">User</option>
<option value="manager">Store Manager</option>
<option value="admin">Admin</option>
</select>

<button type="submit" name="register">Register</button>

</form>

</div>

</div>

</body>
</html>