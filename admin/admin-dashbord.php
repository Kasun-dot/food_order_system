<?php
   include 'headder.php';

   $sql1 = "SELECT * FROM category";
   $result1 = mysqli_query($conn,$sql1);
   $row_count1 = mysqli_num_rows($result1);

   $sql2 = "SELECT * FROM foods";
   $result2 = mysqli_query($conn,$sql1);
   $row_count2 = mysqli_num_rows($result2);

   $sql3 = "SELECT * FROM orders";
   $result3 = mysqli_query($conn,$sql3);
   $row_count3 = mysqli_num_rows($result3);
   

   $sql4 = "SELECT sum(price) as total FROM orders WHERE `status`='deleverd'";
   $result4 = mysqli_query($conn,$sql4);
   
   $row = mysqli_fetch_assoc($result4);

   $totalprice = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .admin-info-top{
            width:100%;
            height:80px;
            display:flex;
            justify-content:center;
            align-items: center;
            color:red;
            background-color:#f1f2f6;
            /*border:1px solid red;*/

        }

        .admin-info-bottom{
            width:100%;
            height:355px;
            display:flex;
            justify-content:space-between;
            align-items: center;
            background-color:#f1f2f6;
            padding-left:80px;
            padding-right:80px;
            /*border:1px solid red;*/
        }

        .admin-dash-info{
            width:250px;
            height:260px;
            border-radius:25px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            background-color:#f3a683;
            border:1px solid red;
        }
       
        .admin-dash-info h1{
            font-size:60px;
        }

        .admin-dash-info h4{
            color:#3B3B98;
        }
    </style>
</head>
<body>
    <div class= "admin-info-top">
        <h1>DASHBORD</h1>
    </div>
    <div class= "admin-info-bottom">
            <div class="admin-dash-info">
                <h1><?php echo $row_count1;?></h1>
                <h4>Categories</h4>
            </div>
            <div class="admin-dash-info">
                <h1><?php echo $row_count2; ?></h1>
                <h4>foods</h4>
            </div>
            <div class="admin-dash-info">
                <h1><?php echo $row_count3;?></h1>
                <h4>Total Orders</h4>
            </div>
            <div class="admin-dash-info">
                <h1>Rs.</h1>
                <h1><?php echo $totalprice; ?></h1>
                <h4>Total Revanue</h4>
            </div>
    </div>
</body>
</html>

<?php
   include 'footer.php';
?>