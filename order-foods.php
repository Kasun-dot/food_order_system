<?php
  include 'mysql_connect.php';

  $requreid = $_GET['foodid'];
  $requredimagename  = $_GET['foodimage'];

  $sql = "SELECT * FROM foods WHERE id = $requreid";
  $result = mysqli_query($conn,$sql);
  $row = mysqli_fetch_assoc($result);

  $selecttitle = $row['title'];
  $selectprice = $row['price'];


  if(isset($_POST['confirmOrder'])){

    $food = $_POST['title'];
    $price = $_POST['price'];
    $qty = $_POST['auatity'];

    $total = $qty * $price ;
    $order_date = date('Y-m-d h:i:sa');
    $status = "Ordered";
    $cus_full_name = $_POST['Full_Name'];
    $cus_contact = $_POST['Phone_Number'];
    $cus_email = $_POST['email'];
    $cus_address = $_POST['address'];

    $sql = "INSERT INTO orders VALUES ('' , '$food' , '$price' , '$qty' , '$total' , '$order_date' , '$status' , '$cus_full_name' , '$cus_contact' , '$cus_email' , '$cus_address')";

    $result = mysqli_query($conn,$sql);

    if($result){
        header("LOCATION:index.php");
    }else{
        echo mysqli_errror($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="order-foods.css">
    <title>Order Foods</title>
</head>
<body>
    <div class="outer">

        <div class="position">
            <p>Order Now-></p>
        </div>
        
        <div class="selected-food">
            <h1 style="color:white; font-weight:bold;">Fill this form to confirm your order</h1>

            
            <form action="" method="POST">
                <fieldset>
                    <legend>Selected Food</legend>
                     <div class="selected-food-inner-top">
                            <div class="selected-food-inner-left">
                                <?php echo '<img src="admin/foods-images/'.$requredimagename.'" style="width:160px; height:160px; border-radius:20px;">' ?>
                                
                            </div>

                            <div class="selected-food-inner-right">
                                <h3 name="title"><?php echo $selecttitle;?></h3>
                                <input type="hidden" name="title" value=<?php echo $selecttitle;?>>
                                <label for="price" name = "price"><?php echo $selectprice;?></label>
                                <input type="hidden" name="price" value=<?php echo $selectprice;?>>
                               
                                <div class="form-group">
                                        <label for="auatity">Quantity</label>
                                        <input type="number" id="auatity" class="form-control" name="auatity" style="width:230px;" required/>
							    </div>
                            </div>
                     </div>

                </fieldset>
                
                
                <fieldset>
                       <legend>Delivery Details</legend>
                
                    <div class="selected-food-inner-bottom">

                            <div class="form-group">
                                <label for="Full_Name">Full Name</label>
                                <input type="text" id="Full_Name" class="form-control" name="Full_Name" style="width:400px;" required/>
							</div>

                            <div class="form-group">
                                <label for="Phone_Number">Phone Number</label>
                                <input type="number" id="Phone_Number" class="form-control" name="Phone_Number" style="width:400px;" required/>
							</div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" class="form-control" name="email" style="width:400px;" required/>
							</div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" id="address" class="form-control" name="address" style="width:400px; height:60px;" required/>
							</div>
                    
                    </div>
                </fieldset>

                <input type="submit" class="btn btn-primary w-100" value="CONFIRM ORDER" name="confirmOrder" style="margin-top:20px; background-color:#e74c3c; border:0;"/>
            </form>
        </div>
    </div>
</body>
</html>