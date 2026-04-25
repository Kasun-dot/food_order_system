<?php
  include 'headder.php';

  if(isset($_POST['add-food'])){

    $titile = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $selectedImageName = $_FILES['select-image']['name'];
    $selectedImageTmpName = $_FILES['select-image']['tmp_name'];
    $category = $_POST['category'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];

    $sql = "INSERT INTO foods VALUES ('' , '$titile' , '$description' ,'$price' , '$selectedImageName' , '$category', '$featured' , '$active')";

    $result = mysqli_query($conn , $sql);

    if($result){
        echo "<script>alert('Susscessfully Inserted Data.')</script>";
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
            display: flex;
            height: 900px;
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
						<h2>ADD FOODS</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#" enctype="multipart/form-data">

							<div class="form-group">
								<label for="title">Title</label>
								<input type="text" id="title" class="form-control" name="title" required/>
							</div>

                            <div class="form-group">
								<label for="description">Description</label>
                                <br>
								<textarea cols="40" rows="2" id="description" name="description"required></textarea>
							</div>

                            <div class="form-group">
								<label for="price">Price</label>
								<input type="number" id="price" class="form-control" name="price" required/>
							</div>

							<div class="form-group">
								<label for="select-image">Select Image</label>
								<input type="file" id="select-image" class="form-control" name="select-image" style="height:45px"  required/>
							</div>

                            <div class="form-group">
								<label for="category">Category</label>
                                <br>
                                
								<select name="category" id="category" style="width:100%; height:40px;">
                                
                                        <?php
                                        $categorysql = "SELECT id , title FROM category";

                                        $categoryresult = mysqli_query($conn, $categorysql);

                                        if($categoryresult){

                                            while($row = mysqli_fetch_assoc($categoryresult)){
                                                $requiredid = $row['id'];
                                                $requiredtitle = $row['title'];
                                                   
                                                echo  '<option value='.$requiredid.'>'.$requiredtitle.'</option>';

                                            }

                                             
                                        }
                                        
                                        ?>  
                                  
                                </select>
							</div>

							<div class="form-group">
								<label for="featured">Featured</label>
                                <br>
                                <div style="display:flex; justify-content:flex-start; width:140px;">
                                    yes
								    <input type="radio" id="featured" class="form-control" name="featured" style="font-size:10px;" value = "yes" required/>
                                    no
                                    <input type="radio" id="featured" class="form-control" name="featured" style="font-size:10px;" value = "no" required/>
                                </div>
							</div>

                            <hr>
                            
                            <div class="form-group">
								<label for="active">Active</label>
                                <br>
                                <div style="display:flex; justify-content:flex-start; width:140px;">
                                    yes
								    <input type="radio" id="active" class="form-control" name="active" style="font-size:10px;" value = "yes" required/>
                                    no
                                    <input type="radio" id="active" class="form-control" name="active" style="font-size:10px;" value = "no" required/>
                                </div>
							</div>
							
							<input type="submit" class="btn btn-primary w-100" value="ADD" name="add-food"/>
						</form>
					</div>
					<div class="card-footer text-right">
						<small>WoW Foods Add Foods </small>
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