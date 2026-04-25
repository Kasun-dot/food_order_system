<?php 
  include 'headder.php';


  if(isset($_POST['signup'])){
	$full_name = $_POST['full_name'];
	$email = $_POST['email'];
	$password = $_POST['password'];


	$sql = "INSERT INTO `admin` VALUES ('' ,'$full_name' , '$email' , '$password')";

	$result = mysqli_query($conn,$sql);

	if($result){
		$message = "Successfully Saved";
		header("LOCATION:admin.php");
	}else{
		 die(mysqli_error($conn));
	}
  }
?>


<!DOCTYPE html>
<html>
<head>
	<title>Signup page</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/admin.css">
	
</head>
<body>
	<div class="adminsignup">
		<div class="container vh-100">
			<div class="row justify-content-center h-100">
				<div class="card w-50 my-auto shadow">
					<div class="card-header text-center bg-primary text-white">
						<h2>ADD ADMIN</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#">
							<div class="form-group">
								<label for="full_name">Full Name</label>
								<input type="text" id="full_name" class="form-control" name="full_name" required/>
							</div>
							<div class="form-group">
								<label for="email">E-mail</label>
								<input type="email" id="email" class="form-control" name="email"  required/>
							</div>
							<div class="form-group">
								<label for="password">Password</label>
								<input type="text" id="password" class="form-control" name="password"  required/>
							</div>
							
							<input type="submit" class="btn btn-primary w-100" value="ADD" name="signup"/>
						</form>
					</div>
					<div class="card-footer text-right">
						<small>Already have an account <a href="index.php">login</a></small>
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



