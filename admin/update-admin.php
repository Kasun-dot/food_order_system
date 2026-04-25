<?php 
  include 'headder.php';
  
   $requestid = $_GET['adminid']; 

   $sqlupdate = "SELECT * FROM `admin` WHERE id = '$requestid'";

   $selectedAdmin = mysqli_query($conn,$sqlupdate);

   $row = mysqli_fetch_assoc($selectedAdmin);

   $selectedFullName = $row['full_name'];
   $selectedemail = $row['email'];
   $selectedPassword = $row['password'];


  if(isset($_POST['update'])){
	$full_name = $_POST['full_name'];
	$email = $_POST['email'];
	$password = $_POST['password'];


	$sql = "UPDATE `admin` SET 	full_name = '$full_name' , email = '$email' , `password`= '$password' WHERE id = '$requestid'";

	$result = mysqli_query($conn,$sql);

	if($result){
		$message = "Successfully Updated";
		header("LOCATION:admin.php");
	}else{
		 die(mysqli_error($conn));
	}
  }
?>


<!DOCTYPE html>
<html>
<head>
	<title>Admin Update page</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/admin.css">
	
</head>
<body>
	<div class="adminsignup">
		<div class="container vh-100">
			<div class="row justify-content-center h-100">
				<div class="card w-50 my-auto shadow">
					<div class="card-header text-center bg-primary text-white">
						<h2>UPDATE ADMIN</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#">
							<div class="form-group">
								<label for="full_name">Full Name</label>
								<input type="text" id="full_name" class="form-control" name="full_name" value = <?php echo $selectedFullName ?> required/>
							</div>
							<div class="form-group">
								<label for="email">E-mail</label>
								<input type="email" id="email" class="form-control" name="email"  value= <?php echo $selectedemail ?> required/>
							</div>
							<div class="form-group">
								<label for="password">Password</label>
								<input type="text" id="password" class="form-control" name="password" value=<?php echo $selectedPassword ?> required/>
							</div>
							
							<input type="submit" class="btn btn-primary w-100" value="UPDATE" name="update"/>
						</form>
					</div>
					<div class="card-footer text-right">
						<small>WoW FooDs UpdaTe aDmin</small>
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



