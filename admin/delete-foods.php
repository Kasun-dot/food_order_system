<?php
  session_start();
  
  include '../mysql_connect.php';

  $requestid = $_GET['foodid'];
  
  $requestimagename = $_GET['foodimg'];

  if(isset($requestid)){

    $sql = "DELETE FROM foods WHERE id = '$requestid'";

    $result = mysqli_query($conn,$sql);

    if($result){
        $removeimg = "foods-images/".$requestimagename;
        unlink($removeimg);
        header("Location:foods.php");
    }else{
        die(mysqli_error($conn));
    }
  }
?>