<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

<title>Clothing Store Inventory System</title>

<!-- LINK EXTERNAL CSS -->
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="overlay">

    <div class="content">

        <h1>Shanghai Mall</h1>

        <h2>Clothing Store Inventory System</h2>

        <?php if(isset($_SESSION['role'])) { ?>

            <?php if($_SESSION['role'] == 'admin') { ?>

                <a href="admin_dashboard.php">
                    <button>Go To Admin Dashboard</button>
                </a>

            <?php } elseif($_SESSION['role'] == 'manager') { ?>

                <a href="manager_dashboard.php">
                    <button>Go To Manager Dashboard</button>
                </a>

            <?php } else { ?>

                <a href="user_dashboard.php">
                    <button>Go To User Dashboard</button>
                </a>

            <?php } ?>

            <a href="logout.php">
                <button>Logout</button>
            </a>

        <?php } else { ?>

            <a href="login.php">
                <button>Login</button>
            </a>

            <a href="register.php">
                <button>Register</button>
            </a>

        <?php } ?>

    </div>

</div>

</body>

</html>