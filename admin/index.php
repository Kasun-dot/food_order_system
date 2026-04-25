<?php 
        session_start();
		include "../mysql_connect.php";

        if($_SERVER['REQUEST_METHOD'] == 'POST'){

			$email = $_POST['email'];
			$password = $_POST['password'];
            
			$_SESSION['useremail'] = $email;

			$sql = "SELECT * FROM `admin`  WHERE  email = '$email' AND  `password` = '$password'";

			$result = mysqli_query($conn,$sql);

            if(mysqli_num_rows($result) ==1){
			
				$row = mysqli_fetch_assoc($result);

				if($row['email'] === $email && $row['password'] === $password){
					
					header("Location:admin-dashbord.php");
			
				}else{
					header("Location:index.php");	
					
				}
		}
	}
?>


<!DOCTYPE html>
<html>
<head>
	<title>login Page</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="css/admin.css">
	
</head>
<body>
	<div class="adminlogin">  
		<div class="container vh-100">
			<div class="row justify-content-center h-100">
				<div class="card w-25 my-auto shadow">
					<div class="card-header text-center bg-primary text-white">
						<h2>LOGIN</h2>
					</div>
					<div class="card-body">
						<form method = "POST" action="#">
							<div class="form-group">
								<label for="email">Email</label>
								<input type="email" id="email" class="form-control" name="email" required/>
							</div>
							<div class="form-group">
								<label for="password">Password</label>
								<input type="password" id="password" class="form-control" name="password"  required/>
							</div>
							
							<input type="submit" class="btn btn-primary w-100" value="Login" name="btnlogin"/>
						</form>
					</div>
					<div class="card-footer text-right">
						<small>&copy;All right receved WoW FooDs</small>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>






