<?php
  include 'headder.php';
  
  $requireid = $_GET['orderid'];
  /*$requiredfoodprice = $_GET['foodprice'];*/

  $sql1 = "SELECT * FROM orders WHERE id = $requireid";

  $result1 = mysqli_query($conn,$sql1);
  
  
     $row = mysqli_fetch_assoc($result1);

     $sectedorederid = $row['id'];
     $selectedordertitle = $row['food'];
     $selectedfoodprice = $row['price'];
     $selectedorderquqntity = $row['qty'];
     $selectedorderstatus = $row['status'];
     

  

  if(isset($_POST['update'])){

    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $sql = "UPDATE orders SET qty = $quantity , total = $selectedfoodprice*$quantity, `status` = '$status' WHERE id= $requireid";

    $result = mysqli_query($conn,$sql);

    if($result){
        header("LOCATION:food-orders.php");    
    }else{
        mysqli_error($conn);
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        .add-category-outer{
            display: flex;
            height: 680px;
            justify-content:center;
            align-items:flex-start;
            background-image:url(https://wallpapers.com/images/hd/food-4k-spdnpz7bhmx4kv2r.jpg);
            background-size:cover;
            background-position:center;
            padding-top:30px;
        }
      
    </style>
</head>
<body>
  <div class="add-category-outer">
     <div class="container vh-100">
			<div class="row justify-content-center h-100">
				<div class="card w-40 my-auto shadow">
					<div class="card-header text-center bg-primary text-white">
						<h2>UPDATE ORDERS</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#">

							<div class="form-group">
								<label for="foodid">FOOD ID</label>
								<input type="number" id="foodid" class="form-control" name="foodid" value=<?php echo $sectedorederid; ?> disabled required/>
							</div>

                            <div class="form-group">
								<label for="foodtitle">FOOD TITLE</label>
								<input type="text" id="foodtitle" class="form-control" name="foodtitle" value=<?php echo $selectedordertitle;?> disabled required/>
							</div>

                            <div class="form-group">
								<label for="price">PRICE</label>
								<input type="number" id="price" class="form-control" name="price" value=<?php echo $selectedfoodprice; ?> disabled required/>
							</div>

                            <div class="form-group">
								<label for="quantity">QUANTITY</label>
								<input type="number" id="quantity" class="form-control" name="quantity" value=<?php echo $selectedorderquqntity; ?> required/>
							</div>

                            <div class="form-group">
								<label for="status">STATUS</label>
                                <br>
                                
								<select name="status" id="status" style="width:100%; height:40px;">
                                   <option value="ordered">ORDERED</option>
                                   <option value="on delevery">ON DELEVERY</option>
                                   <option value="deleverd">DELEVERD</option>
                                   <option value="canceled">CANCELED</option> 
                                </select>
							</div>

                            <hr>

							<input type="submit" class="btn btn-primary w-100" value="UPDATE" name="update"/>
						</form>
					</div>
					<div class="card-footer text-right">
						<small>WoW Foods update Foods </small>
					</div>
				</div>
			</div>
		</div>
   </div>
</body>
</html>

<?php
  include 'footer.php';
?>