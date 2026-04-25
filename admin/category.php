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
            color:#227093;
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
            text-align:center;
        }

        .admin-info-bottom table tbody td{
            font-size:18px;
            text-align:center;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class= "admin-info-top">
        <a href="add-category.php" class="btn btn-success" style="margin-right:250px; margin-left:50px;">ADD CATEGORY</a>
        <h1>Category Information</h1>
    </div>
    <div class= "admin-info-bottom">
            <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>TITLE</th>
                                <th>IMAGE</th>
                                <th>FEATURED</th>
                                <th>ACTIVE</th>
                                <th>OPTION</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php

                            $sql = "SELECT * FROM `category`";
                            $result = mysqli_query($conn,$sql);
                            if($result){
                                while($row = mysqli_fetch_assoc($result)){

                                    $id = $row['id'];
                                    $title = $row['title'];
                                    $image_name = $row['image_name'];
                                    $featured = $row['featured'];
                                    $active = $row['active'];

                                echo '<tr>
                                        <td>'.$id.'</td>
                                        <td>'.$title.'</td>
                                        <td>
                                           <img src= "categoty-images/'.$image_name.'"  style="width:100px; height:100px;" alt="This is an image";
                                        </td>
                                        <td>'.$featured.'</td>
                                        <td>'.$active.'</td>
                                        <td>
                                            <a href="update-category.php?categoryid='.$id.'&categoryimage='.$image_name.'" class="btn btn-success btn-sm">Update</a>  
                                            <a href="delete-category.php?categoryid='.$id.'&categoryimage='.$image_name.'" class="btn btn-danger btn-sm">Delete</a>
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