<?php
   include 'headder.php';
   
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
            color:#1B1464;
            background-color:#f1f2f6;
            /*border:1px solid red;*/

        }

        .admin-info-bottom{
            width:100%;
            height:vh;
            display:flex;
            justify-content:center;
            align-items: flex-start;
            color:#F79F1F;
            background-color:#f1f2f6;
            padding-left:40px;
            /*border:1px solid red;*/
        }
        .admin-info-bottom table thead th{
            color:#0652DD;
            font-size:20px;
            text-align:center;
        }

        .admin-info-bottom table tbody td{
            font-size:18px;
            text-align:center;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class= "admin-info-top">
        <h1>FOOD ORDERS</h1>
    </div>
    <div class= "admin-info-bottom">
            <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>F/D</th>
                                <th>P/C</th>
                                <th>QTY</th>
                                <th>TOTAL</th>
                                <th>O_DATE</th>
                                <th>S/T</th>
                                <th>C_NAME</th>
                                <th>C_CON</th>
                                <th>C_EMAIL</th>
                                <th>C_ADD</th>
                                <th>O/N</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php

                            $sql = "SELECT * FROM orders";
                            $result = mysqli_query($conn,$sql);
                            if($result){
                                while($row = mysqli_fetch_assoc($result)){

                                    $id = $row['id'];
                                    $food = $row['food'];
                                    $price = $row['price'];
                                    $qty = $row['qty'];
                                    $total = $row['total'];
                                    $order_date = $row['order_date'];
                                    $status = $row['status'];
                                    $customer_name = $row['customer_name'];
                                    $customer_contact = $row['customer_contact'];
                                    $customer_email = $row['customer_emal'];
                                    $customer_address = $row['customer_address'];

                                echo '<tr>
                                        <td>'.$id.'</td>
                                        <td>'.$food.'</td>
                                        <td>Rs.'.$price.'</td>
                                        <td>'.$qty.'</td>
                                        <td>Rs.'.$total.'</td>
                                        <td>'.$order_date.'</td>
                                        <td>'.$status.'</td>
                                        <td>'.$customer_name.'</td>
                                        <td>'.$customer_contact.'</td>
                                        <td>'.$customer_email.'</td>
                                        <td>'.$customer_address.'</td>
                                        <td>
                                            <a href="update-orders.php?orderid='.$id.'&foodprice='.$price.'" class="btn btn-success btn-sm">Update</a>  
                                        </td>
                                    </tr>';

                                }
                            }
                        
                        ?> 
                        
                        </tbody>
            </table>
    </div>
</body>
</html>

<?php
   include 'footer.php';
?>