<?php
  include 'mysql_connect.php';
  
  $requreid = $_GET['categoryid'];
  
  
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer-foods-caategories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="customer-foods.css" style="text/css">

    <style>
        .outer{
            width: 100%;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .outer table th{
            text-align:center;
            color:#5f27cd;
            font-size:20px;
        }

        .outer table tbody td{
            text-align:center;
            vertical-align: middle;
            font-size:18px;
        }
    </style>

</head>
<body style="background-color:rgb(243, 243, 237);">
    <!--nav bar-->
    <div class="navbar">

        <div class="inner-nav">
            <img src="images/logo.png" alt="This is an logo image">
        </div>

        <div class="inner-nav">
            <a href="index.php" class="choice">HOME</a>
            <a href="customer-category.php" class="choice">CATEGORIES</a>
            <a href="customer-all-foods.php" class="choice">FOODS</a>
        </div>

        <div class="inner-nav">
            <img src="images/QR.png" alt="This is an image" style="width:50px; height:50px; margin-left:30px;">
            <img src="images/QR.png" alt="This is an image" style="width:50px; height:50px;">
        </div>

    </div>

<!--nav bar-->   

    <h1 style="text-align:center; color:#d48814; margin-top:50px;">Explore Categories Foods</h1>

        <div class="outer">

            <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>TITLE</th>
                                <th>IMAGE</th>
                                <th>DESCRIPTION</th>
                                <th>PRICE</th>
                                <th>AVAILABLE</th>
                                <th>FOODS</th>
                                <th>ORDER</th>

                            </tr>
                        </thead>
                        <tbody>
                        <?php
                           
                           if(isset($requreid)){

                            $sql = "SELECT * FROM foods WHERE category_id = $requreid";
                            $result = mysqli_query($conn,$sql);
                            if($result){
                                while($row = mysqli_fetch_assoc($result)){

                                    $id = $row['id'];
                                    $title = $row['title'];
                                    $discription = $row['description'];
                                    $price = $row['price'];
                                    $image_name = $row['image_name'];
                                    $categoryid = $row['category_id'];
                                    $featured = $row['featured'];
                                    $active = $row['active'];

                                echo '<tr>
                                        <td>'.$title.'</td>
                                        <td>
                                           <img src= "admin/foods-images/'.$image_name.'"  style="width:100px; height:100px;" alt="This is an image";
                                        </td>
                                        <td>'.$discription.'</td>
                                        <td>Rs.'.$price.'</td>
                                        <td>'.$active.'</td>
                                        <td>'.$featured.'</td>
                                        <td>
                                            <a href="order-foods.php?foodid='.$id.'&foodimage='.$image_name.'" class="btn btn-primary ">ORDER</a> 
                                        </td>
                                    </tr>';

                                }
                            }

                           }else{
                                
                            $sql = "SELECT * FROM foods";
                            $result = mysqli_query($conn,$sql);
                            if($result){
                                while($row = mysqli_fetch_assoc($result)){

                                    $id = $row['id'];
                                    $title = $row['title'];
                                    $discription = $row['description'];
                                    $price = $row['price'];
                                    $image_name = $row['image_name'];
                                    $categoryid = $row['category_id'];
                                    $featured = $row['featured'];
                                    $active = $row['active'];

                                echo '<tr>
                                        <td>'.$title.'</td>
                                        <td>
                                           <img src= "admin/foods-images/'.$image_name.'"  style="width:100px; height:100px;" alt="This is an image";
                                        </td>
                                        <td>'.$discription.'</td>
                                        <td>Rs.'.$price.'</td>
                                        <td>'.$active.'</td>
                                        <td>'.$featured.'</td>
                                        <td>
                                            <a href="order-foods.php?foodid='.$id.'&foodimage='.$image_name.'" class="btn btn-primary ">ORDER</a> 
                                        </td>
                                    </tr>';

                                }
                            }


                           }
                        ?> 
                        
                        </tbody>
            </table>

        </div>
<!--footer-->
<div class="footer">
            
            <div>
              <h6>Follow us on</h6>
            </div>
        
             <div class="smedia fbg1">
                 <img src="https://img.freepik.com/free-psd/social-media-logo-design_23-2151296987.jpg" alt="This is an image">
             </div>
             <div class="smedia fbg1">
                 <img src="https://img.freepik.com/premium-vector/instagram-icon_459124-2001.jpg?semt=ais_hybrid" alt="This is an image">
             </div>
             <div class="smedia fbg1">
                 <img src="https://t4.ftcdn.net/jpg/04/83/36/97/360_F_483369745_d9uQmdRaUGrZjuZC95rh10o64eYunK6c.jpg" alt="This an image">
             </div>
 
             <div>
              <h6>Facebook Instagrame Twitter</h6>
            </div>
         
     </div>
 <!--footer-->

</body>
</html>