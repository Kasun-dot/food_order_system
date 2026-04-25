<?php
session_start();
include '../mysql_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css"  style="text/css">
    <link rel="stylesheet" href="css/headder.css"  style="text/css">
    <title>Admin Access</title>
</head>
    <body>
        <div class="navbar">

        <div class="inner-nav">
            <img src="../images/logo.png" alt="This is an logo image">
        </div>

        <div class="inner-nav">
            <a href="../index.php" target="_blank" class="choice">HOME</a>
            <a href="admin-dashbord.php" class="choice">D/B</a>
            <a href="admin.php" class="choice">ADMIN</a>
            <a href="category.php" class="choice">CATEGORY</a>
            <a href="foods.php" class="choice">FOOD</a>
            <a href="food-orders.php" class="choice">ORDER</a>
            <a href="admin-logout.php" class="choice">LOGOUT</a>
        </div>

        <div class="inner-nav">
             <h5 style="color:#B53471;">Logged email : <?php echo $_SESSION['useremail']?></h5>
        </div>

        </div>
    </body>
</html>