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
            justify-content:flex-start;
            align-items: center;
            color:#F79F1F;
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
            color:#4834d4;
            font-size:20px;
        }
    </style>
</head>
<body>
    <div class= "admin-info-top">
        <a href="add-admin.php" class="btn btn-primary" style="margin-right:250px; margin-left:50px;">ADD ADMIN</a>
        <h1>Administrators Information</h1>
    </div>
    <div class= "admin-info-bottom">
            <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full_Name</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Option</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php

                            $sql = "SELECT * FROM `admin`";
                            $result = mysqli_query($conn,$sql);
                            if($result){
                                while($row = mysqli_fetch_assoc($result)){

                                    $id = $row['id'];
                                    $full_name = $row['full_name'];
                                    $email = $row['email'];
                                    $password = $row['password'];

                                echo '<tr>
                                        <td>'.$id.'</td>
                                        <td>'.$full_name.'</td>
                                        <td>'.$email.'</td>
                                        <td>'.$password.'</td>
                                        <td>
                                        <a href="update-admin.php?adminid='.$id.'" class="btn btn-success btn-sm">Update</a>  
                                        <a href="delete-admin.php?adminid='.$id.'" class="btn btn-danger btn-sm">Delete</a>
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