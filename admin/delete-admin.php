<?php
  session_start();
  
  include '../mysql_connect.php';

  $requestid = $_GET['adminid'];

  if(isset($requestid)){

    $sql = "DELETE FROM `admin` WHERE id = '$requestid'";

    $result = mysqli_query($conn,$sql);

    if($result){
        header("Location:admin.php");
    }else{
        die(mysqli_error($conn));
    }
  }
?>