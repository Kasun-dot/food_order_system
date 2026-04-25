<?php
  include 'headder.php';

  $requestid = $_GET['categoryid'];
  $requestimg = $_GET['categoryimage'];

  $sqlupdate = "SELECT * FROM category WHERE id = '$requestid'";

  $selectedCategory = mysqli_query($conn,$sqlupdate);

  $row = mysqli_fetch_assoc($selectedCategory);

  $SelectedTitile =$row['title'];
  $SelectedImage = $row['image_name'];
  $SelectedFeatured = $row['featured'];
  $SelectedActive = $row['active'];

  if(isset($_POST['update-category'])){

    $removeimg = "categoty-images/".$selectedImageName;
    unlink($removeimg);

    $titile = $_POST['title'];
    $selectedImageName = $_FILES['select_image']['name'];
    $selectedImageTmpName = $_FILES['select_image']['tmp_name'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];



    $sql = "UPDATE category SET  title = '$titile' , image_name = '$selectedImageName' , featured = '$featured' , active = '$active' WHERE  id =$requestid";

    $result = mysqli_query($conn,$sql);

    if($result){
        /*echo "<script>alert('Susscessfully Updated Data.')</script>";*/
        move_uploaded_file($selectedImageTmpName,'categoty-images/'.$selectedImageName);
        header("LOCATION:category.php");
        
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
            height:800px;
            display: flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            background-image:url(https://wallpapers.com/images/hd/food-4k-spdnpz7bhmx4kv2r.jpg);
            background-size:cover;
            background-position
            padding-top:80px;

        }
      
    </style>
</head>
<body>
  <div class="add-category-outer">
     <div class="container vh-100">
			<div class="row justify-content-center h-100">
				<div class="card w-40 my-auto shadow">
					<div class="card-header text-center bg-primary text-white">
						<h2>UPDATE CATEGORY</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#" enctype="multipart/form-data">
							<div class="form-group">
								<label for="title">Title</label>
								<input type="text" id="title" class="form-control" name="title" value = <?php echo $SelectedTitile; ?> required/>
							</div>

                            <div class="form-group">
                                <?php
                                  echo  '<img src="categoty-images/'.$requestimg.'" alt="This is an image" width= "100px" height="100px" >';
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
							
							<input type="submit" class="btn btn-primary w-100" value="UPDATE" name="update-category"/>
						</form>
					</div>
					<div class="card-footer text-right">
						<small>WoW Foods update Category </small>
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