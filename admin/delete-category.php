<?php
  session_start();
  
  include '../mysql_connect.php';

  $requestid = $_GET['categoryid'];
  
  $requestimagename = $_GET['categoryimage'];

  if(isset($requestid)){

    $sql = "DELETE FROM category WHERE id = '$requestid'";

    $result = mysqli_query($conn,$sql);

    if($result){
        $removeimg = "categoty-images/".$requestimagename;
        unlink($removeimg);
        header("Location:category.php");
    }else{
        die(mysqli_error($conn));
    }
  }
?>