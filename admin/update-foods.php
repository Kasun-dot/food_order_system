<?php
  include 'headder.php';

  $requestid = $_GET['foodid'];
  $requestimg = $_GET['foodimg'];

  $sqlupdate = "SELECT * FROM foods WHERE id = '$requestid'";

  $selectedCategory = mysqli_query($conn,$sqlupdate);

  $row = mysqli_fetch_assoc($selectedCategory);

  $SelectedTitile =$row['title'];
  $selectedprice = $row['price'];
  $SelectedImage = $row['image_name'];
  $SelectedFeatured = $row['featured'];
  $SelectedActive = $row['active'];

  if(isset($_POST['update-food'])){

    $removeimg = "foods-images/".$SelectedImage;
    unlink($removeimg);

    $titile = $_POST['title'];
    $price = $_POST['price'];
    $selectedImageName = $_FILES['select_image']['name'];
    $selectedImageTmpName = $_FILES['select_image']['tmp_name'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];



    $sql = "UPDATE foods SET  title = '$titile' , price = $price,  image_name = '$selectedImageName' , featured = '$featured' , active = '$active' WHERE  id =$requestid";

    $result = mysqli_query($conn,$sql);

    if($result){
        /*echo "<script>alert('Susscessfully Updated Data.')</script>";*/
        move_uploaded_file($selectedImageTmpName,'foods-images/'.$selectedImageName);
        header("LOCATION:foods.php");
        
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
            height:900px;
            display: flex;
            flex-direction:column;
            justify-content:flex-start;
            align-items:center;
            background-image:url(https://wallpapers.com/images/hd/food-4k-spdnpz7bhmx4kv2r.jpg);
            background-size:cover;
            background-position:center;
            padding-top:60px;
        }
      
    </style>
</head>
<body>
  <div class="add-category-outer">
     <div class="container vh-100">
			<div class="row justify-content-center h-100">
				<div class="card w-40 my-auto shadow">
					<div class="card-header text-center bg-primary text-white">
						<h2>UPDATE FOODS</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#" enctype="multipart/form-data">
							<div class="form-group">
								<label for="title">Title</label>
								<input type="text" id="title" class="form-control" name="title" value=<?php echo $SelectedTitile; ?> required/>
							</div>

                            <div class="form-group">
								<label for="title">Price</label>
								<input type="number" id="price" class="form-control" name="price" value = <?php echo $selectedprice; ?> required/>
							</div>

                            <div class="form-group">
                                <?php
                                  echo  '<img src="foods-images/'.$requestimg.'" alt="This is an image" width= "100px" height="100px" >';
                                ?>
                                      
							</div>

							<div class="form-group">
								<label for="select_image">Select Image</label>
								<input type="file" id="select_image" class="form-control" name="select_image" style="height:45px" required/>
							</div>
							<div class="form-group">
								<label for="featured">Featured</label>
                                <br>
                                <div style="display:flex; justify-content:flex-start; width:140px;">
                                    yes
								    <input type="radio" id="featured" class="form-control" name="featured" style="font-size:10px;" value="yes" <?php if($SelectedFeatured == 'yes') echo 'checked'; ?> required/>
                                    no
                                    <input type="radio" id="featured" class="form-control" name="featured" style="font-size:10px;" value="no"  <?php if($SelectedFeatured == 'no') echo 'checked'; ?> required/>
                                </div>
							</div>

                            <hr>
                            
                            <div class="form-group">
								<label for="active">Active</label>
                                <br>
                                <div style="display:flex; justify-content:flex-start; width:140px;">
                                    yes
								    <input type="radio" id="active" class="form-control" name="active" style="font-size:10px;" value="yes" <?php if($SelectedActive == 'yes') echo 'checked'; ?> required/>
                                    no
                                    <input type="radio" id="active" class="form-control" name="active" style="font-size:10px;" value="no" <?php if($SelectedActive == 'no') echo 'checked'; ?> required/>
                                </div>
							</div>
							
							<input type="submit" class="btn btn-primary w-100" value="UPDATE" name="update-food"/>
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